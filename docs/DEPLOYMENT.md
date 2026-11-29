# cPanel deployment and recovery

This runbook uses EABB’s private application and public document-root arrangement. The Bagimu cPanel account and authorised staging URL have not been supplied. Do the account preflight and staging promotion once access and authorisation are available.

## Build and preflight

Run `php artisan test` and `vendor/bin/pint --test`, then run `python3 scripts/package-release.py` on a laptop with PHP, Composer and Node installed. It builds Vite assets, stages the current working files, installs locked production dependencies and runs a staging-mode smoke test with an isolated database. Add `--archive /path/to/bagimu-release.tar.gz` when an archive is needed. Record a SHA-256 checksum when transferring an archive. The package contains only selected application source, public assets, dependencies and example deployment files. Runtime uploads, submissions, credentials, database dumps and old WordPress backups stay out of it.

Confirm the account’s web handler in MultiPHP Manager and check the exact PHP CLI binary used by cron with `php -v`, `php -m` and `composer check-platform-reqs --no-dev`. Both runtimes need PHP 8.3 or newer with Argon2id password support (check that `password_algos()` includes `argon2id`), the Laravel core extensions and PDO MySQL, Intl, XMLReader and Zip. Check the hosting account’s database server and permissions for migrations, document-root control, Apache rewrite support and HTTPS. Test private storage and write access to `storage/` and `bootstrap/cache/` as the web user. Set PHP upload and POST limits to accommodate a 5 MB CV plus form overhead. Verify CLI `pcntl`, `proc_open`, cron and SMTP separately. Use cPanel’s web PHP settings or a temporary protected diagnostic to verify the web runtime and remove the diagnostic after checking.

## Staging and cutover

1. Put the application outside `public_html`. Prefer a domain document root pointing to the release’s `public/` directory. If the root is fixed, copy only the staged `public/` files into it and adapt the supplied `public_html-index.php` to the private application path. Rename that template to `index.php` in the document root. Preserve the cPanel PHP handler, rewrites, and needed ACME files. Keep the private copy of `public/` in sync for CLI commands.
2. Create the server’s private `.env` from the template. Use a distinct staging database and `APP_ENV=staging`. Keep indexing disabled on staging and require authentication at the hosting layer. Configure the real canonical origin as `https://bagimupreandprimaryschool.co.ug` for production and use HTTPS and one canonical hostname. Confirm host redirects and legacy paths together. Preserve the production app key across releases and separate the staging key.
3. Verify the transferred checksum, back up the existing site and enable maintenance mode for cutover. Keep the existing production environment, storage and database. Apply `php artisan migrate --force`, refresh cached configuration, routes and views with `php artisan optimize`, then bring the site back up after checks.
4. Confirm the homepage, academics, news, gallery, contact, staff sign-in, private CV access, all three submission paths and a synthetic end-to-end mail notification on staging. Verify rewrite and canonical behavior, especially slash variants and legacy redirects, and validate the HTTPS certificate and forwarded scheme. Confirm the expiry behavior for job markup and the sitemap. Verify photo and privacy approval before enabling them. Enable indexing after production acceptance and rerun the public checks.
5. Configure independent staff mailboxes and enable the bounded scheduler below. Run `php artisan schedule:list` with the cron PHP binary and check that queued synthetic mail reaches the expected inbox. Check failed jobs and cPanel delivery logs separately.

## Notification cron

Set `SCHOOL_CRON_WORKER=true` and add this entry with the account’s verified PHP CLI and private application path.

```cron
* * * * * /path/to/php /home/ACCOUNT/bagimuschool/artisan schedule:run >> /home/ACCOUNT/bagimuschool/storage/logs/cron.log 2>&1
```

The worker uses a shared database lock, runs for up to 40 seconds before starting its final job, and sets a 15-second job timeout. Keep the database queue retry window above the job timeout. For a managed persistent worker, disable cron mode and point the worker at the `school-mail` queue. Check failed jobs with `php artisan queue:failed`, resolve mail or recipient issues, then retry by ID with `php artisan queue:retry ID`. Rotate the cron log and verify that staff can access saved submissions during mail outages.

## Backup and rollback

Before migration, back up the private application, public web root, database and the complete private storage directory to a protected location outside the document root. Include uploaded gallery photos and CVs in protected server backups. Verify checksums and confirm that authorised staff can restore the database. Keep the production app key with the protected environment, since changing it can invalidate sessions and encrypted data.

If checks fail, keep the site in maintenance while you identify the failure. Restore the previous application and public assets using a verified backup. Preserve the live environment and current uploads. Check database compatibility before reverting schema or restoring a dump. Preserve submissions made after the backup and take a fresh protected snapshot before any database recovery. If reverting to a version that signs in by email, retain the migrated user records and use a pre-existing staff account with an email address to sign in. Refresh caches and repeat the smoke checks before reopening.

## Search and conversion checks

Verify a domain property in Search Console via DNS when authorised. Submit `/sitemap.xml` after enabling production indexing, inspect the canonical homepage, admissions, gallery, news and one live vacancy, then review indexing and redirects. Validate `JobPosting` with Google’s Rich Results Test after the school enables online applications. Closed and expired roles should return 404, omit their job markup and stay out of the sitemap. Keep application routes, confirmations and the panel out of discovery. [Search Console](https://search.google.com/search-console/about) · [Google JobPosting guidance](https://developers.google.com/search/docs/appearance/structured-data/job-posting)

Filament counts provide a baseline for received applications and enquiries. If analytics is approved, measure application starts, successful submissions, visit enquiries, and call or WhatsApp clicks as event counts. Send only event names and broad workflow type. Strip form values, applicant identifiers, references, filenames, and query parameters from analytics. Confirm the reports after launch and use field Core Web Vitals when traffic is sufficient.

## Local mobile lab baseline

Measured during initial Phase 3 with compiled Vite assets in headless Chrome, a 390 × 900 CSS pixel viewport at DPR 2, an empty browser cache, 4× CPU slowdown, and throttled networking at 150 ms latency and 1.6 Mbps download. The median comes from three local runs per page with reduced motion enabled. The preview used an isolated SQLite database and the locally permitted pupil photo selection.

| Page | LCP | CLS | TTFB |
| --- | ---: | ---: | ---: |
| Home | 2.25 s | 0.00 | 154 ms |
| About | 2.18 s | 0.00 | 156 ms |
| Admissions | 1.78 s | 0.00 | 154 ms |

Repeat on the authorised cPanel staging URL with a real phone and the final approved content. Use field measurements once the live site has sufficient traffic.
