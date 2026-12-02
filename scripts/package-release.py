#!/usr/bin/env python3
"""Build and verify a local cPanel release of the current checkout."""

import argparse
import base64
from datetime import datetime, timezone
from hashlib import sha256
import json
import os
import secrets
from pathlib import Path
import shutil
import subprocess
import tarfile
import tempfile
from zipfile import ZIP_DEFLATED, ZipFile

ROOT = Path(__file__).resolve().parents[1]
APP_DIRS = {"app", "bootstrap", "config", "database", "lang", "public", "resources", "routes"}
ROOT_FILES = {"artisan", "composer.json", "composer.lock"}


def run(cwd, *command, env=None):
    subprocess.run(command, cwd=cwd, env=env, check=True)


def copy_source(stage):
    names = subprocess.check_output(
        ["git", "ls-files", "-z", "--cached", "--others", "--exclude-standard"], cwd=ROOT,
    ).decode().split("\0")
    for name in set(filter(None, names)):
        path = Path(name)
        parts = path.parts
        if name not in ROOT_FILES and parts[0] not in APP_DIRS:
            continue
        if name.startswith(("bootstrap/cache/", "public/storage/", "public/uploads/", "public/build/")):
            continue
        if name != "public/.htaccess" and any(part.startswith(".") for part in parts):
            continue
        if path.name == "auth.json" or path.suffix.lower() in {".sql", ".sqlite", ".zip", ".gz", ".bak", ".log", ".key", ".pem"}:
            continue
        source = ROOT / path
        if not source.exists():
            continue
        if not source.is_file() or source.is_symlink() or ROOT not in source.resolve().parents:
            raise RuntimeError(f"Invalid source file: {name}")
        target = stage / path
        target.parent.mkdir(parents=True, exist_ok=True)
        shutil.copy2(source, target)


def stage_release(stage):
    copy_source(stage)
    source_build = ROOT / "public/build"
    manifest = json.loads((source_build / "manifest.json").read_text())
    assets = {"manifest.json"}
    for entry in manifest.values():
        assets.add(entry["file"])
        assets.update(entry.get("css", []))
        assets.update(entry.get("assets", []))
    for name in assets:
        source = source_build / name
        if source_build not in source.resolve().parents or source.is_symlink():
            raise RuntimeError(f"Invalid Vite asset: {name}")
        target = stage / "public/build" / name
        target.parent.mkdir(parents=True, exist_ok=True)
        shutil.copy2(source, target)

    for path in (
        "bootstrap/cache", "storage/app/private", "storage/app/public",
        "storage/framework/cache/data", "storage/framework/sessions",
        "storage/framework/views", "storage/logs",
    ):
        (stage / path).mkdir(parents=True, exist_ok=True)
    for name in ("public_html-index.php", "production.env.example", "UPGRADE.md"):
        shutil.copy2(ROOT / "docs/deployment" / name, stage)
    run(stage, "composer", "install", "--no-dev", "--prefer-dist", "--optimize-autoloader", "--no-interaction")
    run(stage, "composer", "check-platform-reqs", "--no-dev")


def smoke_test(stage, temp):
    database = temp / "smoke.sqlite"
    database.touch()
    storage = temp / "smoke-storage"
    shutil.copytree(stage / "storage", storage)
    cache = storage / "bootstrap-cache"
    cache.mkdir()
    env = os.environ.copy()
    env.update({
        "APP_ENV": "staging",
        "APP_DEBUG": "false",
        "APP_KEY": "base64:" + base64.b64encode(secrets.token_bytes(32)).decode(),
        "APP_URL": "https://staging.example.test",
        "SITE_INDEXABLE": "false",
        "DB_CONNECTION": "sqlite",
        "DB_URL": "",
        "DB_DATABASE": str(database),
        "LARAVEL_STORAGE_PATH": str(storage),
        "APP_CONFIG_CACHE": str(cache / "config.php"),
        "APP_ROUTES_CACHE": str(cache / "routes.php"),
        "SESSION_DRIVER": "array",
        "CACHE_STORE": "array",
        "MAIL_MAILER": "array",
    })
    run(stage, "php", "artisan", "migrate", "--force", "--no-interaction", env=env)
    run(stage, "php", "artisan", "config:cache", env=env)
    run(stage, "php", "artisan", "route:cache", env=env)
    run(stage, "php", str(ROOT / "scripts/smoke-release.php"), env=env)

    public_root = temp / "public_html"
    shutil.copytree(stage / "public", public_root)
    shutil.copyfile(stage / "public_html-index.php", public_root / "index.php")
    for document_root in (stage / "public", public_root):
        page = subprocess.check_output(
            ["php", str(document_root / "index.php")], cwd=document_root,
            env={**env, "REQUEST_METHOD": "GET", "REQUEST_URI": "/admissions", "HTTP_HOST": "staging.example.test", "HTTPS": "on"},
        )
        if b'<h1 class="admissions-title">Admissions</h1>' not in page or b"/build/assets/" not in page:
            raise RuntimeError(f"Public front controller smoke test failed in {document_root}")
    print("Direct and split document root front controllers passed.")


def write_zip(destination, source, prefix=Path()):
    with ZipFile(destination, "x", ZIP_DEFLATED) as archive:
        for entry in sorted(source.rglob("*")):
            if entry.is_symlink():
                raise RuntimeError(f"Unexpected symlink in release: {entry}")
            name = str(prefix / entry.relative_to(source))
            archive.write(entry, name)
    with ZipFile(destination) as archive:
        if archive.testzip() is not None:
            raise RuntimeError(f"ZIP failed its integrity check: {destination}")


def write_cpanel_release(destination, stage, public_root):
    destination.parent.mkdir(parents=True, exist_ok=True)
    with tempfile.TemporaryDirectory(prefix=".bagimu-package-", dir=destination.parent) as directory:
        bundle = Path(directory) / "bundle"
        bundle.mkdir()
        application = bundle / "bagimu-application.zip"
        web_root = bundle / "bagimu-public-html.zip"

        write_zip(application, stage, Path("bagimuschool"))
        write_zip(web_root, public_root)

        checksums = []
        for archive in (application, web_root):
            digest = sha256()
            with archive.open("rb") as contents:
                for chunk in iter(lambda: contents.read(1024 * 1024), b""):
                    digest.update(chunk)
            checksums.append(f"{digest.hexdigest()}  {archive.name}\n")
        (bundle / "SHA256SUMS.txt").write_text("".join(checksums), encoding="ascii")

        # Publish both ZIPs and their checksums together after verification.
        bundle.rename(destination)

    print(f"cPanel release ready in {destination}")
    for name in ("bagimu-application.zip", "bagimu-public-html.zip", "SHA256SUMS.txt"):
        print(f"  {name}")


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    output = parser.add_mutually_exclusive_group()
    output.add_argument("--archive", type=Path, help="Write a new .tar.gz instead of ZIPs")
    output.add_argument("--cpanel-zips-dir", type=Path, help="Override the timestamped ZIP output folder")
    output.add_argument("--check-only", action="store_true", help="Build and smoke-test without writing an archive")
    args = parser.parse_args()

    destination = args.cpanel_zips_dir
    if not args.check_only and not args.archive:
        if destination is None:
            stamp = datetime.now(timezone.utc).strftime("%Y%m%d-%H%M%SZ")
            destination = ROOT / "release" / f"bagimu-cpanel-{stamp}"
        if destination.exists() and (not destination.is_dir() or any(destination.iterdir())):
            parser.error(f"Choose an empty or new output folder: {destination}")

    run(ROOT, "npm", "run", "build")
    with tempfile.TemporaryDirectory(prefix="bagimu-release-") as directory:
        temp = Path(directory)
        stage = temp / "bagimuschool"
        stage.mkdir()
        stage_release(stage)
        smoke_test(stage, temp)

        if args.archive:
            with tarfile.open(args.archive, "x:gz") as archive:
                archive.add(stage, arcname="bagimuschool")
            print(f"Release written to {args.archive}")
        elif destination is not None:
            write_cpanel_release(destination, stage, temp / "public_html")
        else:
            print("Release build and smoke test passed.")


if __name__ == "__main__":
    main()
