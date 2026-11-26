<p align="center"><img src="docs/assets/bagimu-crest.png" alt="Bagimu Pre and Primary School crest" width="130"></p>

# Bagimu Pre and Primary School

The new website for Bagimu Pre and Primary School in Bbira–Nakabugo, Wakiso. Families will be able to explore the school and apply for an intake online. Teachers will be able to browse vacancies and apply, and school staff will manage both workflows, news and galleries in Filament.

**Project status** · Planning and design review. The repository currently contains project documentation and browser mockups.

## Review the project

- [Website structure and implementation plan](docs/WEBSITE-PLAN.md)
- [Homepage, admissions and careers mockups](docs/mockups/index.html) · Open locally in a browser. The mockups read preview photos from the sibling `PICTURES/` folder in the original project workspace.

## Proposed local development setup

Once the foundation phase is implemented, use PHP 8.3+, Composer 2, MySQL or MariaDB, and Node 22.12+ with npm. The proposed stack is Laravel 13, Blade, Filament 5 and Vite. The implementation will document the exact supported versions and verify these commands against a clean checkout.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
```

Create a local database and set its connection in `.env`. Then:

```bash
php artisan migrate
php artisan storage:link
npm run build
composer run dev
```

The proposed local public site is `http://localhost:8000` and the admin panel is at `/admin`. The foundation phase will document staff provisioning, development mail, private file storage, and the test commands. Use synthetic application records for development.

## Source materials

The supplied source material lives in the parent project folder. `PICTURES/` contains image candidates, `UI CONCEPTS/` contains design references, and `BACKUP/` contains the old WordPress site and MySQL export. Keep backups, raw application records and environment credentials outside the repository. Publish only approved, optimised images and reviewed content.
