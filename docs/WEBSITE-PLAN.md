# Bagimu website plan

## What the first release should deliver

Help a parent decide whether Bagimu is right for their child, find the next intake, and submit an application from a phone. Give teaching candidates a clear path from a live vacancy to a completed application. Give school staff one place to manage intakes, vacancies, incoming applications, photos and news.

The site has separately routed pages. The primary navigation is **Home · About · Learning · School Life · Admissions · Contact**, with **Apply for admission** as the prominent action. Show an explicit Home link in the desktop and mobile navigation. The crest also links to Home. Careers appears in the utility navigation and footer and stays reachable from the mobile menu.

## Public site structure

| Page or route | Content and primary action |
| --- | --- |
| Home `/` | School introduction, one strong Bagimu photo, admissions and visit actions, learning pathways, school-life gallery, latest approved news and practical contact information. |
| About `/about` | School story, founders, mission, Christian motto and approach to learning. Include leadership profiles when biographies and portraits are approved. |
| Learning `/learning` | Overview linking to `/learning/early-years` and `/learning/primary`. Explain teaching approach, a typical day and the confirmed classes under each stage. Link directly to eligible intake choices. |
| School Life `/school-life` | Approved activities, facilities and pupil leadership. Link to `/gallery` and album detail pages when albums have enough material. |
| Admissions `/admissions` | Current intakes, eligible classes, steps, confirmed requirements, fees or fee enquiry, FAQs and a visit enquiry. When all intakes are closed, show a contact path and clear guidance. |
| Apply `/admissions/apply` | Guardian application, with intake and class selection, contact details, minimal pupil details, review and confirmation with a reference. |
| News `/news`, `/news/{slug}` | School updates and announcements with original publication dates. Current term dates can live in Admissions until there is enough content for a dedicated calendar. |
| Careers `/careers`, `/careers/{slug}`, `/careers/{slug}/apply` | Current vacancies with role, location, qualifications, deadline and application action. Show a clear empty state and enforce deadlines when submissions are received. |
| Contact `/contact` | Confirmed phone, WhatsApp, email, directions and a short visit/general enquiry form, with a linked map. |
| Privacy `/privacy` | School-approved privacy information with application-specific notices at collection. Application confirmations and admin pages stay out of search. |

## Visual direction

Use the authentic crest, a warm cream background, deep plum for headings and navigation, berry for primary actions, and ochre for small highlights. Pair an expressive serif headline with a clean sans-serif. Let the scale and composition of the school photography carry the homepage. Use a single asymmetric crop, generous spacing and restrained hand-drawn accents around younger learners’ content. Keep forms, admissions instructions and vacancies visually quiet.

Use Commuter Sans or Graphik when licensed webfont assets are supplied. Start with a system sans fallback and keep the display and body families in CSS variables for a later typography pass. Exclude Inter from the public site and the branded Filament panel, including framework defaults.

Green Hills is the main reference for confident photography, visible admissions and easy-to-find learning stages. Acadia informs the section rhythm and editorial hierarchy. Local concepts 1 and 3 inform the softer shapes, and concept 2 informs the institutional warmth. Build an original Bagimu layout around the school’s own crest, content and photos.

The review mockup covers a responsive homepage, a guardian application preview and a careers board with one illustrative vacancy. Mockup language, role details and intake presentation are for review. The contact area can surface WhatsApp and visit enquiries once the school confirms the details. For motion, use short entrance and interaction transitions, keep content visible without JavaScript and honour reduced-motion preferences. [Green Hills Academy](https://greenhillsacademy.rw/) · [Acadia University Classic](https://wp.themepure.net/acadia/university-classic/)

## Admissions and hiring

| Workflow | Public experience | Filament workflow |
| --- | --- | --- |
| Admissions | Choose an open intake and eligible class. A parent or guardian completes a short application and receives a reference and next steps. Start with guardian phone, optional email, minimal pupil details and a guardian declaration. Confirm exact fields with the school. | Manage academic year, term, dates and class availability per intake. Filter applications by intake, class and status. Proposed statuses are Received, In Review, Awaiting Information, Offered, Enrolled, and Closed. Record notes and status changes. |
| Careers | Browse live vacancies and submit contact details, a CV and any approved role-specific requirements. Show a confirmation after successful submission. | Draft, publish, close and archive vacancies. Review applications by vacancy. Proposed statuses are Received, In Review, Shortlisted, Interview, Hired, and Closed. Record notes and status changes. |

Use separate admissions and hiring permissions, alongside content editor and administrator access. Design the dashboard around new applications, active intakes and vacancies, and content awaiting publication. Configure admissions and hiring notifications separately. Save the application before queueing a delivery, and use references and protected admin links in staff notifications. Handle retries and repeated submissions safely. The first release assumes no public applicant accounts and no online payments.

Keep application files in private storage with authenticated, authorised access. Start admissions without document uploads where the school can collect documents later, and validate file type and size for CVs. Confirm the required guardian consent, privacy wording, retention periods, storage and staff access with the school before collecting live data. Approve photographs for publication, especially pupil images. [Uganda Data Protection and Privacy Act](https://ict.go.ug/site/documents/Data-Protection-and-Privacy-Act-2019.pdf)

## Content migration and discoverability

Use the SQL dump as the primary editorial inventory. It contains the home, about, contact, prefects, admissions and staff enrolment pages, as well as one published school story. It also contains sample pages, hotel-theme entries, stock testimonials, and form-related tables. Extract approved public copy, slugs, dates and corresponding media from the dump, ZIP and curated picture folder. Review and clean WordPress shortcodes and embedded markup. Keep WordPress accounts, settings and private submissions outside the new app.

Use the exported screenshots to cross-check the old layouts and forms. `Admission-Form-2024.pdf` includes school requirements and a pupil enrolment form. `EnrollmentForm.pdf` is a staff enrolment form with employment and payroll fields. Confirm whether the school still uses the staff form and where it should live. Ask the school to confirm canonical phone, WhatsApp, email, directions, current class range, day or boarding options, fees, dates and photo permissions before publishing. The old requirements sheet and website give differing contact information. Keep approved downloads that still serve families. Treat rankings or awards as dated editorial claims and confirm supporting evidence before featuring them.

Draft legacy redirects now and verify the URL inventory against WordPress data, sitemaps and Search Console before release. Preserve legacy destinations where suitable and use single-hop permanent redirects when the equivalent moves.

| Old URL | Proposed destination |
| --- | --- |
| `/home/` | `/` |
| `/about-us/` | `/about` |
| `/contact-us/` | `/contact` |
| `/prefects/` | `/school-life#pupil-leadership`, if the section is approved |
| `/enrollment-form/` | `/admissions` |
| `/staff-enrolment-form/` | `/careers`, if the school confirms the old page served the same purpose |
| Existing published article | Its matching article under `/news/`, if approved |

Use page-level titles and descriptions, canonical URLs from the configured domain, Open Graph images, XML sitemap, robots directives, and relevant structured data for the school, breadcrumbs, articles and individual active vacancies. Test expired vacancies and remove their job markup when they close. Keep staging out of search and verify production canonicals, redirects, search directives and Search Console after cutover. [Google Search Central job posting guidance](https://developers.google.com/search/docs/appearance/structured-data/job-posting)

## Build and launch

Follow EABB’s Laravel 13, Blade, MySQL/MariaDB, Vite, custom CSS and vanilla JavaScript architecture, with Filament 5 for staff. Reuse the approach to server-rendered SEO, public and admin asset isolation, reduced-motion support, editorial defaults and deployment checks. Keep the homepage and information architecture in reviewed templates. Use Filament resources for posts, gallery albums and media, intakes, vacancies and applications, plus limited settings for approved contact details and admissions notices. [Laravel deployment requirements](https://laravel.com/framework/docs/13.x/deployment) · [Filament installation](https://filamentphp.com/docs/5.x/introduction/installation)

**cPanel deployment.** Verify the selected account’s web and CLI PHP versions and extensions, MySQL/MariaDB, enabled cron, upload limits and SMTP. Build Vite assets locally and prepare a release that can ship Composer dependencies for the verified target. Point the document root to Laravel’s `public/` if the account supports it. If the domain is fixed to `public_html/`, keep the application outside it and serve only public files with an adapted front controller. Keep private files outside the document root under either layout. Use the database queue with a bounded, non-overlapping scheduled worker when a managed worker is unavailable. [cPanel MultiPHP Manager](https://docs.cpanel.net/cpanel/software/multiphp-manager-for-cpanel/) · [cPanel Cron Jobs](https://docs.cpanel.net/cpanel/advanced/cron-jobs/) · [Laravel scheduling](https://laravel.com/framework/docs/13.x/scheduling) · [Laravel queue workers](https://laravel.com/framework/docs/13.x/queues)

**Performance and accessibility.** Provide responsive image sources, crop around subjects, set intrinsic dimensions, prioritise the hero and lazy-load below-the-fold media. Use lightweight fonts and defer optional JavaScript. Aim for good mobile Core Web Vitals at the 75th percentile once field data is available (LCP ≤ 2.5 s, INP ≤ 200 ms, CLS ≤ 0.1). Use mobile lab checks before launch and test keyboard navigation, contrast, zoom, form error recovery and reduced motion on key screens. [Core Web Vitals](https://web.dev/articles/vitals)

**Launch verification.** Exercise successful, invalid and repeated form submissions, closed intakes and vacancies, private access boundaries, mail retries, publishing and sitemap eligibility. Test from a real phone on a constrained connection. Verify production mail, storage, queue and scheduled tasks, backups and rollback, and have school staff run through publishing a vacancy, processing an application and adding a gallery. Update the branded README with tested setup and staff onboarding.

**Results to measure.** Use Filament counts as the source for completed admissions and teacher applications. Track admissions starts, successful submissions, visit enquiries and call/WhatsApp clicks where analytics is approved. Compare completion rates, enquiry volumes and staff follow-up time during the first intake against any available baseline. Keep names, phone numbers, email addresses and application references out of analytics.

## Implementation phases

| Phase | Deliverable and completion check |
| --- | --- |
| 1. Foundation and public pages | Scaffold the stack in the existing repository, set up branding and responsive navigation, and build the core public pages from the approved mockups. Establish SEO templates, assets, initial content inventory and reproducible local setup. Review desktop and mobile pages before expanding. |
| 2. Filament, admissions and careers | Implement editorial resources, intake and vacancy management, submission forms, staff queues, role-based access and mail. Verify that a parent and teacher can submit end to end and that staff can process both. |
| 3. Migration, refinement and launch readiness | Finalise approved content and media, legacy redirects, search discovery, accessibility and performance. Verify production configuration on staging, set up measurement and document the cutover and rollback. Publish separately when authorised. |

## Implementation prompts

Copy one prompt at a time. Review the result of each phase before sending the next.

### Prompt 1 · Foundation and public pages

> Implement Phase 1 in the existing `bagimuschool` repository. Read the README, the website plan and the mockups in `docs/mockups/`. Use the EABB repo at `/Users/samhez/Documents/Swave Media/EABB/eabbafrica` as a read-only reference for Blade layouts, Vite, motion, technical SEO, Filament setup and its cPanel deployment layout. Use Laravel 13, PHP 8.3+, Blade, Filament 5, MySQL/MariaDB, Vite, custom CSS and vanilla JavaScript. Scope this turn to Phase 1. Leave all work uncommitted and unpushed.
>
> Build a multi-page site with separate, directly accessible routes for Home, About, Learning, School Life, Admissions, News, Careers and Contact, following the sitemap. Use the Bagimu crest, selected school photography and a prominent admissions action. Include a visible Home link in the desktop and mobile navigation as well as the crest link to `/`. Point the primary navigation to the actual page routes. Establish gallery and detail page layouts using reviewed content where available. Show truthful empty states while live admissions, vacancies and editorial management are pending. Use the sibling `PICTURES/`, `UI CONCEPTS/` and `BACKUP/` folders as read-only sources. Make a short inventory of any missing school facts and photo approvals. Keep temporary copy and illustrative content out of indexable production pages.
>
> Use Commuter Sans or Graphik if licensed webfont assets are supplied, with a system sans fallback and a separate serif display family. Keep the type choices in CSS variables. Do not load or configure Inter anywhere, including in Filament’s default font provider. Use restrained motion with reduced-motion support. Keep public assets independent of Filament and Livewire.
>
> Scaffold branded staff sign-in and local admin provisioning. Establish reusable SEO metadata, canonical URLs, social previews, sitemap eligibility and staging indexing controls. Keep Laravel’s public directory deployable independently of private files, and build frontend assets locally so cPanel can serve the result without Node. Document the unverified cPanel PHP and extension requirements. Preserve the crest in the README and replace provisional setup commands with tested instructions.
>
> Run the framework tests, Pint and production asset build. Check key routes, mobile navigation, typography and hero image loading in a browser. Report changes, checks and outstanding content or hosting inputs. End your response with this suggested commit message without making a commit.
>
> `feat: build Bagimu website foundation and public pages`

### Prompt 2 · Filament, admissions and careers

> Implement Phase 2 on the existing Phase 1 code. Read the website plan and preserve the public design, typography and assets. Leave all work uncommitted and unpushed.
>
> Build Filament resources for academic intakes and class availability, admissions applications, vacancies and teacher applications, news, gallery albums and approved site settings. Provide role-based access for administrators, admissions staff, recruiters and editors. Show relevant work on the dashboard and offer filters for each queue. Record application notes and status history. Make draft and published behaviour explicit.
>
> Implement the guardian journey from open intake and class selection to a submitted application and private confirmation reference. Collect the minimum pupil and guardian data listed in the plan, apply school-approved privacy language before live collection, and keep admissions uploads out of the default flow. Build the vacancy board, individual listings and application form with a validated CV upload. Validate intake availability and vacancy deadlines server-side at submission, interpreting school dates in `Africa/Kampala`. Add the contact and visit enquiry workflow with an appropriate staff inbox.
>
> Protect forms with server-side validation, rate limiting, CSRF and duplicate submission handling. Store CVs on a private disk with policy-checked downloads. Persist records before sending notifications. Use a database-backed queue with retry handling, separate staff recipients and references or authorised admin links in notifications. Configure a bounded, non-overlapping worker for cPanel cron using shared application locking. Keep persistent workers or managed services optional. Use synthetic applications and test mail locally.
>
> Verify submission, validation errors and duplicate requests, closed intakes and vacancies, staff permissions and CV access, draft visibility, and mail retries. Verify that records remain available during a mail failure. Run the tests, Pint and asset build. Report test results and decisions still awaiting school confirmation. End your response with this suggested commit message without making a commit.
>
> `feat: add Filament admissions and recruitment workflows`

### Prompt 3 · Migration, optimisation and cPanel launch readiness

> Implement Phase 3 in the existing repository. Read the website plan, inspect the delivered workflows and use EABB’s deployment documentation as a reference. Prepare a deployable release and runbook. Leave work uncommitted and unpushed, and obtain separate authorisation before a production upload, cutover or live configuration change.
>
> Migrate approved public copy, photos, documents and editorial entries from the local WordPress sources. Preserve relevant dates and slugs, add single-hop redirects for approved equivalent destinations and verify the canonical domain. Carry forward approved material only. Validate search metadata, sitemaps, staging indexing controls, public and private route eligibility, and structured data for individual live vacancies. Verify expired postings remove job markup. Document Search Console setup and approved conversion measurement without applicant information.
>
> Optimise responsive images, font loading and optional scripts. Verify navigation, forms and reduced motion on mobile, with keyboard and zoom checks. Record representative mobile lab measurements and leave field measurements for post-launch traffic. Run the full application, formatting and asset checks, and smoke-test the packaged release on authorised staging if available.
>
> Prepare the cPanel runbook and release packaging for the verified account. Check PHP and extensions for both the web and CLI runtimes, database compatibility, Apache rewrites, access for running migrations, public media serving, upload limits, writable directories, cron and SMTP. Prefer serving Laravel’s `public/` directly. For fixed `public_html/`, keep the application and private storage outside the document root, publish only public files and preserve the host’s PHP handler. Ship compiled assets and target-compatible Composer dependencies as needed. Document cron scheduling, mail checks, backup and rollback for code, database and uploads, preservation of the production app key, and post-cutover smoke tests. Keep secrets, private uploads and backups out of the release archive.
>
> Update the branded README with verified setup and staff onboarding. Report the actual verification results and any missing school approvals or account capabilities that affect launch. End your response with this suggested commit message without making a commit.
>
> `chore: prepare Bagimu for cPanel launch`
