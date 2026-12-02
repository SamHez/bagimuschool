# Update the existing Bagimu site on cPanel

Upload the ZIPs to your cPanel account home and extract the files over the existing installation. **Keep your existing `.env`, `APP_KEY`, database and `storage/` directory.** Both ZIPs include compiled assets. The application ZIP also includes the production PHP dependencies.

## 1. Back up and upload

1. In **cPanel → Domains**, confirm the document root for Bagimu. The examples assume the private app is at `~/bagimuschool`. If **Domains** shows `~/bagimuschool/public`, use the application ZIP only. If it shows a separate directory, such as `~/public_html`, use both ZIPs. [cPanel Domains](https://docs.cpanel.net/cpanel/domains/domains/)
2. Keep a private backup of the current app, its hidden `.env`, the entire `storage/` directory and the separate document root if applicable. Export a backup of the existing production database.
3. In **File Manager**, upload the latest ZIPs to your account home beside the `bagimuschool` folder. The application ZIP already contains a top-level `bagimuschool/` folder. The public ZIP contains files for the document root directly. Leave the ZIPs in the account home.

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

## 3. Replace files in the existing folders

Open **cPanel → Terminal**. Use the PHP binary that already works for Bagimu. These commands assume EasyApache PHP 8.4, both ZIPs in your account home, and a working Laravel installation with its current front controller and Apache rules.

```bash
php84=/opt/cpanel/ea-php84/root/usr/bin/php
app="$HOME/bagimuschool"
(
  set -e
  cd "$app"
  "$php84" -v
  "$php84" artisan migrate:status
  "$php84" artisan down
  unzip -o "$HOME/bagimu-application.zip" -d "$HOME" -x 'bagimuschool/public/index.php' 'bagimuschool/public/.htaccess'
)
```

If **Domains** points to `~/bagimuschool/public`, proceed to the migrations. If it points to a separate document root, extract the public ZIP there. Replace `$HOME/public_html` below with the document root shown in cPanel. This keeps the working `index.php`, the hosting directives in `.htaccess` and any `.well-known/` files.

```bash
unzip -o "$HOME/bagimu-public-html.zip" -d "$HOME/public_html" -x 'index.php' '.htaccess'
```

If you prefer **File Manager → Extract** for the application ZIP, extract to the account home and allow file replacement. That extraction also replaces `bagimuschool/public/index.php` and `bagimuschool/public/.htaccess`. Restore your saved copies if they contain host-specific changes. Use the Terminal command above for the public ZIP so the current front controller and PHP handler stay in place.

Once extraction succeeds, run the following in the same Terminal session.

```bash
cd "$app" &&
"$php84" artisan config:clear &&
"$php84" artisan migrate --force --no-interaction &&
"$php84" artisan optimize &&
"$php84" artisan migrate:status
```

Stop if a command fails and resolve the error before reopening. The migration adds the news posts if needed. Existing published article edits and approved covers are preserved.

## 4. Verify and reopen

1. While in maintenance, confirm the migrations completed and both `storage/` and `bootstrap/cache/` are writable by the web runtime. If the live database already has intakes and vacancies, keep them. Use Filament to open the correct intake and enable classes. If you only need to initialise the standard gallery, run `"$php84" artisan db:seed --class=SchoolGallerySeeder --force` from the app directory after confirming the photos are approved. Bundled photos are used when no approved uploaded cover is set and pupil photos are approved for the site.
2. Add or update the cPanel cron entry below. If an existing persistent worker already serves the `school-mail` queue, retain it and use `SCHOOL_CRON_WORKER=false`. Refresh configuration with `"$php84" artisan optimize` after changing the environment.

   ```cron
   * * * * * /opt/cpanel/ea-php84/root/usr/bin/php "$HOME/bagimuschool/artisan" schedule:run >> "$HOME/bagimuschool/storage/logs/cron.log" 2>&1
   ```

3. From `~/bagimuschool`, run `"$php84" artisan schedule:list`, then `"$php84" artisan up`. Confirm the three Bagimu articles on `/news`. Open `/admissions`, expand **School requirements and rules**, confirm the live class options and sign in at `/admin/login`. Use **Site Settings → Privacy and forms** to review the approved privacy notice and availability. Confirm production Turnstile, receipt generation, staff delivery and the guardian confirmation through a controlled submission. Check the inbox as well as **Site Settings → Mail → Open Mail Log**.
4. Confirm indexing and publication settings, then rerun `"$php84" artisan optimize` if changed. The guide presents historical information from the 2024 pack. Families can contact the school for current fees, supplies and rules.

If an upgrade check fails, stop and keep maintenance mode on. Restore the previous app and its matching web files from the protected backup. Review the new migrations before reverting to older code and preserve any new submissions and uploads before considering database recovery. Take a fresh protected database snapshot before restoring a prior dump.
