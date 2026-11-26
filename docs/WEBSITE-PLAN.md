# Bagimu website plan

## What the first release should deliver

Help a parent decide whether Bagimu is right for their child, find the next intake, and submit an application from a phone. Give teaching candidates a clear path from a live vacancy to a completed application. Give school staff one place to manage intakes, vacancies, incoming applications, photos and news.

The primary navigation is **About · Learning · School Life · Admissions · Contact**, with **Apply for admission** as the prominent action. Careers appears in the utility navigation and footer and stays reachable from the mobile menu. The crest links to Home.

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

**Performance and accessibility.** Provide responsive image sources, crop around subjects, set intrinsic dimensions, prioritise the hero and lazy-load below-the-fold media. Use lightweight fonts and defer optional JavaScript. Aim for good mobile Core Web Vitals at the 75th percentile once field data is available (LCP ≤ 2.5 s, INP ≤ 200 ms, CLS ≤ 0.1). Use mobile lab checks before launch and test keyboard navigation, contrast, zoom, form error recovery and reduced motion on key screens. [Core Web Vitals](https://web.dev/articles/vitals)

**Launch verification.** Exercise successful, invalid and repeated form submissions, closed intakes and vacancies, private access boundaries, mail retries, publishing and sitemap eligibility. Test from a real phone on a constrained connection. Verify production mail, storage, queue and scheduled tasks, backups and rollback, and have school staff run through publishing a vacancy, processing an application and adding a gallery. Update the branded README with tested setup and staff onboarding.

**Results to measure.** Use Filament counts as the source for completed admissions and teacher applications. Track admissions starts, successful submissions, visit enquiries and call/WhatsApp clicks where analytics is approved. Compare completion rates, enquiry volumes and staff follow-up time during the first intake against any available baseline. Keep names, phone numbers, email addresses and application references out of analytics.

## Implementation phases for approval

| Phase | Deliverable and completion check |
| --- | --- |
| 1. Foundation and public pages | Scaffold the stack in the existing repository, set up branding and responsive navigation, and build the core public pages from the approved mockups. Establish SEO templates, assets, initial content inventory and reproducible local setup. Review desktop and mobile pages before expanding. |
| 2. Filament, admissions and careers | Implement editorial resources, intake and vacancy management, submission forms, staff queues, role-based access and mail. Verify that a parent and teacher can submit end to end and that staff can process both. |
| 3. Migration, refinement and launch readiness | Finalise approved content and media, legacy redirects, search discovery, accessibility and performance. Verify production configuration on staging, set up measurement and document the cutover and rollback. Publish separately when authorised. |

After plan and design approval, write one implementation prompt per phase. Each prompt will define the expected behaviour, inputs and completion checks, and will end with a suggested commit message. Work stays uncommitted and unpushed.
