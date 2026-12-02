# Update the existing Bagimu site on cPanel

Use `bagimu-application.zip` for either layout. Use `bagimu-public-html.zip` only when cPanel serves a separate document root. Both archives include built assets. The application archive also includes locked Composer dependencies. Keep the existing database, staff accounts, submissions, `APP_KEY` and uploads.

## 1. Check and back up the current installation

- In **cPanel → Domains**, confirm the document root for `bagimupreandprimaryschool.co.ug`. Keep the existing layout. In **MultiPHP Manager**, confirm EasyApache PHP 8.4 for the domain. The last working PHP 8.4 CLI command used `/opt/cpanel/ea-php84/root/usr/bin/php`. Verify the binary and extensions again before the update. [cPanel Domains](https://docs.cpanel.net/cpanel/domains/domains/) · [MultiPHP Manager](https://docs.cpanel.net/cpanel/software/multiphp-manager-for-cpanel/)
- Back up the production database through cPanel or your host’s backup tools. Keep the database dump private. Back up the existing Bagimu application, including its hidden `.env`, and the separate document root if applicable. Include the complete `storage/` tree. Keep backups and ZIPs outside the document root.
- Upload the ZIPs to an empty folder in your account home directory named `bagimu-update-20261202`. The commands below assume the current private application is `~/bagimuschool` and that folder contains the uploaded ZIPs. Adjust those paths if your installation differs. Use the same Terminal session so shell variables remain available.

```bash
php84=/opt/cpanel/ea-php84/root/usr/bin/php
app="$HOME/bagimuschool"
stage="$HOME/bagimu-update-20261202"
"$php84" -v
"$php84" -m
cd "$app" && "$php84" artisan migrate:status
cd "$stage" && unzip bagimu-application.zip
```

Confirm the current migrations and database are accessible. Confirm the PHP runtime has the Composer-required extensions, including PDO MySQL, Intl, XMLReader and Zip, and includes native mbstring, iconv and Argon2id. A scheduler-driven queue worker also needs the host to support `proc_open` and the documented worker runtime. If Terminal is unavailable, ask the host to perform the update.

## 2. Merge the production environment values

Edit the existing private `~/bagimuschool/.env`. Update existing lines in place so each variable appears once. The archive’s `production.env.example` is a reference for the available settings. Replace the uppercase placeholders below with your account’s values.

```dotenv
APP_NAME="Bagimu Pre and Primary School"
APP_ENV=production
APP_KEY=EXISTING_PRODUCTION_APP_KEY
APP_DEBUG=false
APP_URL=https://bagimupreandprimaryschool.co.ug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=EXISTING_CPANEL_DATABASE
DB_USERNAME=EXISTING_CPANEL_DATABASE_USER
DB_PASSWORD="EXISTING_DATABASE_PASSWORD"

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
LOG_CHANNEL=stack
LOG_LEVEL=warning

SITE_INDEXABLE=false
SITE_PUPIL_PHOTOS_APPROVED=false

TURNSTILE_ENABLED=true
TURNSTILE_SITE_KEY="CLOUDFLARE_SITE_KEY"
TURNSTILE_SECRET_KEY="CLOUDFLARE_SECRET_KEY"
TURNSTILE_HOSTNAME=bagimupreandprimaryschool.co.ug

MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_REQUIRE_TLS=true
MAIL_HOST="SMTP_HOST_FROM_CONNECT_DEVICES"
MAIL_PORT=587
MAIL_USERNAME="FULL_SENDING_MAILBOX_ADDRESS"
MAIL_PASSWORD="SENDING_MAILBOX_PASSWORD"
MAIL_FROM_ADDRESS="AUTHORISED_SENDER_ADDRESS"
MAIL_FROM_NAME="Bagimu Pre and Primary School"

SCHOOL_ADMISSIONS_MAIL=
SCHOOL_RECRUITMENT_MAIL=
SCHOOL_ENQUIRIES_MAIL=
SCHOOL_CRON_WORKER=true
```

Keep the actual `APP_KEY` and existing database connection settings, including a different host or port if the working site uses one. Use the exact cPanel database and user names, including prefixes. Keep any working custom session or storage configuration. Remove stale `DB_URL` or `MAIL_URL` entries if they override the connection fields you are setting.

Use the host, mailbox credentials and port shown in **Email Accounts → Connect Devices**. For implicit TLS on port 465, set `MAIL_SCHEME=smtps` and `MAIL_PORT=465`. Set the staff inboxes in **Site Settings → Mail** or provide their fallbacks as `SCHOOL_ADMISSIONS_MAIL`, `SCHOOL_RECRUITMENT_MAIL` and `SCHOOL_ENQUIRIES_MAIL`. The Turnstile site and secret keys come from the Cloudflare widget that allows the canonical hostname above. [cPanel Email Accounts](https://docs.cpanel.net/cpanel/email/email-accounts/) · [Cloudflare Turnstile setup](https://developers.cloudflare.com/turnstile/get-started/)

`SITE_INDEXABLE=false` and `SITE_PUPIL_PHOTOS_APPROVED=false` are conservative values for a first launch. If the existing production site is already approved for indexing or pupil photos, carry its approved values forward.

## 3. Switch to the new application

Choose a maintenance window. These commands stage the new application beside the old one and preserve the old directory for rollback. Use a fresh `backup` path.

```bash
(
  set -eu
  backup="$HOME/bagimuschool-before-20261202"
  next="$stage/bagimuschool"
  test -f "$next/artisan"
  test -f "$app/.env"
  test ! -e "$backup"
  cd "$app"
  "$php84" artisan down
  cp -p "$app/.env" "$next/.env"
  rsync -a "$app/storage/" "$next/storage/"
  cd "$HOME"
  mv "$app" "$backup"
  mv "$next" "$app" || { mv "$backup" "$app"; exit 1; }
  cd "$app"
  "$php84" artisan config:clear
  "$php84" artisan migrate --force --no-interaction
  "$php84" artisan optimize
  "$php84" artisan migrate:status
)
```

If cPanel serves `~/bagimuschool/public`, the application ZIP already supplies the public files. If cPanel serves a separate document root, extract `bagimu-public-html.zip` into an empty folder outside that root. For a working split installation with the same private path, retain the existing `index.php` and `.htaccess` and copy the refreshed public assets. Preserve `.well-known/` and any host-managed files. For example, if **Domains** confirms `~/public_html`:

```bash
mkdir "$stage/fixed-web"
unzip "$stage/bagimu-public-html.zip" -d "$stage/fixed-web"
rsync -a --exclude='/index.php' --exclude='/.htaccess' --exclude='/.well-known/' "$stage/fixed-web/" "$HOME/public_html/"
```

If the current front controller needs replacing, review the included `index.php` and its private app path. Keep the host’s PHP handler and Laravel rewrites in `.htaccess`. Keep the archives and extracted private application outside the public tree.

## 4. Verify and reopen

1. While in maintenance, confirm the migrations completed and both `storage/` and `bootstrap/cache/` are writable by the web runtime. If the live database already has intakes and vacancies, keep them. Use Filament to open the correct intake and enable classes. If you only need to initialise the standard gallery, run `"$php84" artisan db:seed --class=SchoolGallerySeeder --force` from the app directory after confirming the photos are approved. Local database-only edits, including locally edited article covers, are outside the release ZIP.
2. Add or update the cPanel cron entry below. If an existing persistent worker already serves the `school-mail` queue, retain it and use `SCHOOL_CRON_WORKER=false`. Refresh configuration with `"$php84" artisan optimize` after changing the environment.

   ```cron
   * * * * * /opt/cpanel/ea-php84/root/usr/bin/php "$HOME/bagimuschool/artisan" schedule:run >> "$HOME/bagimuschool/storage/logs/cron.log" 2>&1
   ```

3. From `~/bagimuschool`, run `"$php84" artisan schedule:list`, then `"$php84" artisan up`. Open `/admissions`, expand **School requirements and rules**, confirm the live class options and sign in at `/admin/login`. Use **Site Settings → Privacy and forms** to review the approved privacy notice and availability. Confirm production Turnstile, receipt generation, staff delivery and the guardian confirmation through a controlled submission. Check the inbox as well as **Site Settings → Mail → Open Mail Log**.
4. Confirm indexing and publication settings, then rerun `"$php84" artisan optimize` if changed. The guide presents historical information from the 2024 pack. Families can contact the school for current fees, supplies and rules.

If an upgrade check fails, stop and keep maintenance mode on. Restore the previous app and its matching web files from the protected backup. Review the new migrations before reverting to older code and preserve any new submissions and uploads before considering database recovery. Take a fresh protected database snapshot before restoring a prior dump.
