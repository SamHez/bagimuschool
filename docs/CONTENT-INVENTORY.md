# School content and approvals

The local WordPress SQL export and school screenshots provided the original home, about, contact, admissions and pupil leadership material. The new site carries forward the school’s founding story, motto, mission, teaching philosophy, nine objectives, family participation, leadership topic and location. The replacement public phone and email came directly from the project brief. The admissions page identifies legacy class names as historical and uses staff-managed availability for current intakes.

| WordPress material | Migration decision |
| --- | --- |
| Home, About, Contact and Prefects | Reviewed school copy now lives on Home, About, Contact and School Life. The prefects URL redirects to the leadership section. Individual pupils and staff are pending approval. |
| School news | The single published school story uses its original 17 March 2021 date and slug. The summary attributes the distinction to the school’s archive. Obtain substantiation before using any ranking claim in promotion. |
| Admissions form and 2024 PDF | The old URLs redirect to admissions. Obtain an updated, approved document before publishing fees, rules or downloadable forms. |
| Staff enrolment form | The old page redirects to Careers. The supplied `EnrollmentForm.pdf` is a staff onboarding form requesting payroll, tax and identification information. The public pupil application uses the separate minimal guardian workflow. Confirm a current form and its approved internal distribution channel. |
| Menu and theme placeholders | Donate, facilities, e-library, staff, board, school anthem and leadership message lacked substantive destination pages in the backup. Sample and theme-list pages stay outside the new site. |
| Gallery and school photos | Approved editorial albums appear in the public gallery. The legacy pupil photo selection below stays gated in staging and production until approval. |

## Photos

| Source in sibling `PICTURES/` | Use |
| --- | --- |
| `1.jpg` | Campus entrance and production fallback. Confirm it still represents the school. |
| `3.jpg` | Homepage welcome slide. |
| `2.jpg` and `7.jpg` | Homepage and programme imagery for Early Years and Primary. |
| `12.jpg` and `13.jpg` | Local homepage gallery and album. |
| `11.jpg` and `4.jpg` | School Life and Admissions. |

Confirm publication permission for the selected pupil photos before enabling `SITE_PUPIL_PHOTOS_APPROVED`. Optimised versions are stored outside the web root. The crest and share card are public assets.

## Before launch

- Supply current intakes, dates, class ages, requirements, fees and available school services. Confirm continued use of the registration message in Filament.
- Confirm the map pin, office hours, any WhatsApp number and official social profiles.
- Approve privacy wording, the guardian declaration and retention periods for applications, enquiries, staff notes and CVs. Assign workspace roles and notification recipients.
- Verify the hosting account, queue, private storage and real mail delivery using the deployment runbook.
