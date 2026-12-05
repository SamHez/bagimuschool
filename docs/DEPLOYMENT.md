# cPanel deployment and recovery

This runbook uses EABB’s private application and public document-root arrangement. The Bagimu cPanel account and authorised staging URL have not been supplied. Do the account preflight and staging promotion once access and authorisation are available.

For an already installed Laravel site, follow the [existing cPanel installation upgrade](deployment/UPGRADE.md).

## Deploy the ZIPs from cPanel

The **application ZIP** is required for both setups. It contains `bagimuschool/`, production Composer dependencies, compiled public assets and a configuration template. The **public HTML ZIP** contains only public files and a front controller prepared for a fixed `public_html/` document root. The ZIPs contain fresh Laravel migrations and omit local submissions, staff accounts, local sample data, WordPress backups and credentials.

1. **Check the hosting account.** In **Domains**, check which directory serves the domain and whether it can change. In **MultiPHP Manager**, choose PHP 8.3 or newer. Confirm that the account exposes Terminal or SSH and that its CLI PHP also meets the requirements below. If shell access is unavailable, ask the host to run the Laravel setup commands. Check HTTPS and back up the current website and WordPress database before the cutover. [cPanel Domains](https://docs.cpanel.net/cpanel/domains/domains/) · [MultiPHP Manager](https://docs.cpanel.net/cpanel/software/multiphp-manager-for-cpanel/)
2. **Create a fresh database.** In **Database Wizard**, create a MySQL or MariaDB database and a dedicated database user, then assign that user privileges against the new database. Use the exact database and username displayed by cPanel, including any account prefix. Keep the existing WordPress database for rollback. [cPanel Database Wizard](https://docs.cpanel.net/cpanel/databases/database-wizard/)
3. **Extract the application.** In **File Manager**, upload `bagimu-application.zip` to your account home directory and extract it there. The application entry in the home directory should be `/home/ACCOUNT/bagimuschool/artisan`. Enable **Show Hidden Files** so you can see `.htaccess` and `.env`. [cPanel File Manager](https://docs.cpanel.net/cpanel/files/file-manager/)
4. **Configure the private app.** From Terminal, copy the included template into `.env` on the first deployment. In File Manager, edit the private `.env` and set the exact database host, database name, username and password from cPanel. Quote passwords that contain spaces or dotenv metacharacters. Keep `APP_DEBUG=false`, `SITE_INDEXABLE=false` and `SITE_PUPIL_PHOTOS_APPROVED=false` during verification. For a staging domain, use its HTTPS address and `APP_ENV=staging`. If outbound email is still being configured, use `MAIL_MAILER=log` for synthetic checks only and leave live forms disabled.
5. **Run the initial Laravel setup.** Replace `/path/to/php` below with the verified PHP CLI path. Generate the app key once on a fresh installation. For an existing Laravel deployment, retain its `.env`, `APP_KEY`, database and uploads.

   ```bash
   cd ~/bagimuschool
   cp -n production.env.example .env
   # Edit .env now, then run the remaining commands.
   /path/to/php -v
   /path/to/php artisan key:generate
   /path/to/php artisan migrate --force
   /path/to/php artisan bagimu:make-admin
   /path/to/php artisan optimize
   ```

   The bundled dependencies and compiled assets let cPanel run the release without Node or a server-side Composer install. Sign in at `/admin/login` with the username and password you chose in Terminal.

6. **Publish one web-root setup.**
   - **Preferred.** Point the domain to `/home/ACCOUNT/bagimuschool/public`. The application ZIP supplies all files for this layout.
   - **Fixed `public_html/`.** Upload the public HTML ZIP outside the web root and extract it into an empty temporary folder. Replace the current WordPress web files at cutover with the contents of that folder, including hidden `.htaccess`. Keep the account’s PHP handler directives and required `.well-known` files, and preserve the previous site off the web root. The supplied `index.php` resolves the app at `/home/ACCOUNT/bagimuschool`. If the app or domain root uses another location, update the `$base` line before publishing.
7. **Verify before opening.** Test over HTTPS and visit `/admissions`, `/school-life#gallery`, `/admin/login`, `/robots.txt` and `/sitemap.xml`. Confirm the school can sign in, publish an intake and receive a synthetic submission and email in staging. Check that `/.env` is inaccessible. Remove any temporary ZIPs or diagnostics from the public directory. Configure SMTP and the cron entry below before enabling live forms. Enable indexing only after the production site has been accepted. Apply updated environment values with `/path/to/php artisan optimize`.

## Build and preflight

Run `npm run release:cpanel` from the local checkout after installing frontend dependencies. The command needs Python 3, PHP, Composer and Node. It builds Vite assets, installs locked production dependencies in a temporary copy, runs a local smoke test with an isolated database, and verifies both ZIPs. It writes the two ZIPs and `SHA256SUMS.txt` into a new timestamped folder under `release/`. Verify transferred files with `shasum -a 256 -c SHA256SUMS.txt`.

Use `npm run release:cpanel -- --cpanel-zips-dir release/my-update` to choose an output folder, or pass `--check-only` to run the smoke test without building archives. `python3 scripts/package-release.py --archive /path/to/bagimu-release.tar.gz` is available for a tarball. The packages include selected application source, public assets, production dependencies and deployment examples. Runtime uploads, submissions, credentials and backups stay outside the archive.

Confirm the account’s web handler in MultiPHP Manager and check the exact PHP CLI binary used by cron with `php -v`, `php -m` and `composer check-platform-reqs --no-dev`. Both runtimes need PHP 8.3 or newer with Argon2id password support (check that `password_algos()` includes `argon2id`), the Laravel core extensions and PDO MySQL, Intl, XMLReader and Zip. Enable native `mbstring` and `iconv` on the selected EasyApache PHP version. The Symfony Mbstring fallback uses `iconv()` during startup. If Laravel logs `Target class [config] does not exist` after an undefined-function error, resolve the original PHP error before retrying Artisan. Check that MySQL or MariaDB supports InnoDB with full-length `utf8mb4` indexes, and confirm permissions for migrations, document-root control, Apache rewrite support and HTTPS. The app explicitly creates tables using InnoDB. If an earlier attempt failed midway, use a fresh Laravel database and retain the previous one for inspection. Test private storage and write access to `storage/` and `bootstrap/cache/` as the web user. Set PHP upload and POST limits to accommodate a 5 MB CV plus form overhead. Verify CLI `pcntl`, `proc_open`, cron and SMTP separately. Use cPanel’s web PHP settings or a temporary protected diagnostic to verify the web runtime and remove the diagnostic after checking.

## Staging and cutover

1. Put the application outside `public_html`. Prefer a domain document root pointing to the release’s `public/` directory. If the root is fixed, copy only the staged `public/` files into it and adapt the supplied `public_html-index.php` to the private application path. Rename that template to `index.php` in the document root. Preserve the cPanel PHP handler, rewrites, and needed ACME files. Keep the private copy of `public/` in sync for CLI commands.
2. Create the server’s private `.env` from the template. Use a distinct staging database and `APP_ENV=staging`. Keep indexing disabled on staging and require authentication at the hosting layer. Configure the real canonical origin as `https://bagimupreandprimaryschool.co.ug` for production and use HTTPS and one canonical hostname. Confirm host redirects and legacy paths together. Preserve the production app key across releases and separate the staging key.
3. Verify the transferred checksum, back up the existing site and enable maintenance mode for cutover. Keep the existing production environment, storage and database. Apply `php artisan migrate --force`, refresh cached configuration, routes and views with `php artisan optimize`, then bring the site back up after checks.
4. Confirm the homepage, academics, news, gallery, contact, staff sign-in, private CV access, all three submission paths and a synthetic end-to-end mail notification on staging. Verify rewrite and canonical behavior, especially slash variants and legacy redirects, and validate the HTTPS certificate and forwarded scheme. Confirm the expiry behavior for job markup and the sitemap. Verify photo and privacy approval before enabling them. Enable indexing after production acceptance and rerun the public checks.
5. Configure independent staff mailboxes and enable the bounded scheduler below. Run `php artisan schedule:list` with the cron PHP binary and check that queued synthetic mail reaches the expected inbox. Check failed jobs and cPanel delivery logs separately.

## Turnstile and SMTP

Create a Managed widget in Cloudflare Turnstile. Allow the actual public hostname and use a separate site key and secret for staging. Put these values in the private server environment.

```dotenv
TURNSTILE_ENABLED=true
TURNSTILE_SITE_KEY="your-site-key"
TURNSTILE_SECRET_KEY="your-secret-key"
TURNSTILE_HOSTNAME=bagimupreandprimaryschool.co.ug
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_REQUIRE_TLS=true
MAIL_HOST="smtp-host-from-your-provider"
MAIL_PORT=587
MAIL_USERNAME="your-sending-mailbox"
MAIL_PASSWORD="your-smtp-password"
MAIL_FROM_ADDRESS="your-authorised-sender"
MAIL_FROM_NAME="Bagimu Pre and Primary School"
QUEUE_CONNECTION=database
SCHOOL_CRON_WORKER=true
```

Use the host, port and sender listed under the mailbox's **Connect Devices** settings. Use `MAIL_SCHEME=smtps` for implicit TLS on port 465 when required by the provider. Keep any old `MAIL_URL` unset so it does not override the connection fields. Confirm SPF and DKIM for the sending domain and test delivery to a controlled inbox. [Laravel mail](https://laravel.com/docs/13.x/mail) · [Cloudflare Turnstile](https://developers.cloudflare.com/turnstile/get-started/server-side-validation/)

Set the admissions, careers and enquiries inboxes in **Site Settings → Mail**. The corresponding `SCHOOL_ADMISSIONS_MAIL`, `SCHOOL_RECRUITMENT_MAIL` and `SCHOOL_ENQUIRIES_MAIL` environment variables are optional fallbacks. The address in **Contact** is the reply-to address on applicant confirmations. **Mail Log** records transport acceptance, failures and retries. Check the recipient inbox and host mail logs to establish delivery and diagnose bounces.

Use the school's approved privacy wording before enabling online forms. The Turnstile widget loads only on public submission screens and its server response is checked per workflow. On staging, submit synthetic admissions, teacher and visit requests and verify that the staff notifications and both types of applicant confirmation arrive. Use the production widget on the verified hostname and refresh configuration with `php artisan optimize` after editing the environment.

After reviewing launch content with the school, run `php artisan db:seed --class=SchoolLaunchSeeder --force` once. It sets up January 2027 registration, the editable school gallery and any missing draft vacancy listings. It closes the superseded 2026 intake while retaining application records. The imported school photos require `SITE_PUPIL_PHOTOS_APPROVED=true` for production display. The migrations also install missing vacancy listings as drafts on an existing site. Review their descriptions and deadlines in Filament before publication. The default intake closes at the end of 31 January 2027 and the vacancies at the end of 15 January 2027, Kampala time. Set a vacancy to Closed to withdraw it while preserving references to applications already received.

## Notification cron

Set `SCHOOL_CRON_WORKER=true` and add this entry with the account’s verified PHP CLI and private application path.

```cron
* * * * * /path/to/php /home/ACCOUNT/bagimuschool/artisan schedule:run >> /home/ACCOUNT/bagimuschool/storage/logs/cron.log 2>&1
```

The worker uses a shared database lock, runs for up to 40 seconds before starting its final job, and sets a 25-second job timeout. Keep the database queue retry window above the job timeout. For a managed persistent worker, disable cron mode and point the worker at the `school-mail` queue. Use **Site Settings → Mail → Open Mail Log** to inspect failed mail, fix the underlying issue and retry that message. Use `php artisan queue:failed` for worker-level diagnostics. Rotate the cron log and verify that staff can access saved submissions during mail outages.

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
