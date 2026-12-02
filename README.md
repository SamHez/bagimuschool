<p align="center"><img src="docs/assets/bagimu-crest.png" alt="Bagimu Pre and Primary School crest" width="130"></p>

# Bagimu Pre and Primary School

The new website for Bagimu Pre and Primary School in Bbira–Nakabugo, Wakiso. Families will be able to explore the school and apply for an intake online. Teachers will be able to browse vacancies and apply, and school staff will manage both workflows, news and galleries in Filament.

**Project status** · Phase 3 local release preparation. Public pages, staff workflows and the reviewed WordPress migration are available in the local preview. Production forms require school-approved privacy text and activation in Filament.

## Review the project

- [Website structure and implementation plan](docs/WEBSITE-PLAN.md)
- [Three implementation prompts](docs/WEBSITE-PLAN.md#implementation-prompts) · Run one phase per turn.
- [Initial planning mockups](docs/mockups/index.html) · These record the original concepts. Use the Laravel preview to review the current site. The mockups read photos from the sibling `PICTURES/` folder.
- [Content sources and outstanding approvals](docs/CONTENT-INVENTORY.md)
- [cPanel deployment, release checks and rollback](docs/DEPLOYMENT.md)

## Local development

Install PHP 8.3+, Composer 2, MySQL or MariaDB, and Node 22.12+ on the 22.x line or Node 24+ with npm. The site uses Laravel 13, Blade, Filament 5 and Vite. Enable `pdo_mysql` for development and `pdo_sqlite` for the test suite.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
```

Create an empty local database and set `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`. Use `DB_SOCKET` if your database uses a local socket. Then run the migrations, build the assets and start Laravel.

```bash
php artisan migrate
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. Use `composer run dev` for Vite hot reload while editing. Keep `APP_URL` aligned with the URL used to open the site.

Create a local staff administrator interactively and sign in at `http://127.0.0.1:8000/admin/login`. Use the username and password you enter when prompted.

```bash
php artisan bagimu:make-admin
```

The command prompts for a display name, username and password. An email address is optional in the database and is never requested at sign-in or by this command. Usernames are case-insensitive and may contain letters, digits, hyphens and underscores. Existing staff get `staff-ID` as their username when you run the migration and keep their existing password. List the staff usernames locally with the following command.

```bash
php artisan tinker --execute='App\Models\User::whereNotNull("username")->get(["name", "username"])->each(fn ($user) => dump($user->name, $user->username));'
```

The existing administrator flag still grants full access. For other staff accounts, pass one role per account.

| Role | Access |
| --- | --- |
| `admin` | All workspaces and public site settings |
| `admissions` | Intakes, class availability, admissions applications, general and visit enquiries |
| `recruiter` | Vacancy publishing, teacher applications and CV downloads |
| `editor` | News and gallery albums |

### Test the workflows locally

Run `php artisan db:seed --class=SchoolLaunchSeeder` to set up the January 2027 intake and three editable vacancies. The same command imports the school’s existing gallery into **School Website → Gallery Albums** and closes the superseded 2026 intake. Use `php artisan db:seed --class=SchoolGallerySeeder` to import just the gallery. The imported photos also require `SITE_PUPIL_PHOTOS_APPROVED=true` for production display. Manage notification recipients and open the Mail Log from **Site Settings → Mail**. Use synthetic applicant information and a sample CV for local testing.

1. Sign in and create a published intake whose opening and closing times span the current time. Create an available class for it.
2. Create a published vacancy with an active application window. Use synthetic details and a synthetic PDF when submitting a teacher application.
3. Submit applications and a visit enquiry, then review their records, update statuses and add internal notes in Filament. Staff set dates in Kampala time. Laravel stores them in UTC.
4. Set the three `SCHOOL_*_MAIL` recipients from `.env.example` to synthetic addresses and keep `MAIL_MAILER=log`. Process the database queue locally with `php artisan queue:work database --queue=school-mail --stop-when-empty --max-time=40 --timeout=25`.

Local development forms accept synthetic data using a test notice. Staging and production require the administrator to enter approved wording under **Site settings** and enable online forms. The approval applies to all three collection paths. A submission stores the notice shown to the applicant. Repeating the same form submission returns its existing receipt.

Teacher CVs and editorial gallery uploads use different directories under `storage/app/private`. The app authorises CV downloads through the staff panel. An album becomes public only when its status is Published and the school has approved its photos. Publish news by setting the status to Published and supplying a publication date.

## Verification

```bash
php artisan test
vendor/bin/pint --test
npm run build
php artisan route:list
```

## Deployment target

After installing the project dependencies, run this on your computer from the repository root whenever you need new cPanel ZIPs.

```bash
npm run release:cpanel
```

The command builds and checks the site locally, then prints the new `release/bagimu-cpanel-…/` folder containing `bagimu-application.zip`, `bagimu-public-html.zip` and `SHA256SUMS.txt`. Use the [direct cPanel upgrade guide](docs/deployment/UPGRADE.md) to update an existing installation. See the [deployment runbook](docs/DEPLOYMENT.md) for first-time setup, mail and rollback.

The release check prepares an ephemeral copy with compiled assets and production Composer dependencies and checks it using SQLite. The runbook covers when to generate a distributable archive and verify it on the hosting account.

## Source materials

The supplied source material lives in the parent project folder. `PICTURES/` contains image candidates, `UI CONCEPTS/` contains design references, and `BACKUP/` contains the old WordPress site and MySQL export. Keep backups, raw application records and environment credentials outside the repository. Publish only approved, optimised images and reviewed content.
