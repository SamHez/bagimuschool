# School content and approvals

The local WordPress SQL export and school screenshots provided the original home, about, contact, admissions and pupil leadership material. The new site carries forward the school’s founding story, motto, mission, teaching philosophy, nine objectives, family participation, leadership topic and location. The replacement public phone and email came directly from the project brief. The admissions page identifies legacy class names as historical and uses staff-managed availability for current intakes.

| WordPress material | Migration decision |
| --- | --- |
| Home, About, Contact and Prefects | Reviewed school copy now lives on Home, About, Contact and School Life. The prefects URL redirects to the leadership section. Individual pupils and staff are pending approval. |
| School news | The single published school story uses its original 17 March 2021 date and slug. The summary attributes the distinction to the school’s archive. Obtain substantiation before using any ranking claim in promotion. |
| Admissions form and 2024 PDF | The old URLs redirect to admissions. The registration card summarises the 2024 supply lists, dated fees and school rules and directs families to the office for current requirements. The online application uses the existing minimal fields. Obtain current school approval before publishing a new fee schedule or adding enrolment fields. |
| Staff enrolment form | The old page redirects to Careers. The supplied `EnrollmentForm.pdf` is a staff onboarding form requesting payroll, tax and identification information. The public pupil application uses the separate minimal guardian workflow. Confirm a current form and its approved internal distribution channel. |
| Menu and theme placeholders | Donate, facilities, e-library, staff, board, school anthem and leadership message lacked substantive destination pages in the backup. Sample and theme-list pages stay outside the new site. |
| Gallery and school photos | Approved editorial albums appear in the public gallery. The legacy pupil photo selection below stays gated in staging and production until approval. |

## Photos

| Source in sibling `PICTURES/` | Use |
| --- | --- |
| `1.jpg` | Campus entrance and production fallback. Confirm it still represents the school. |
| `3.jpg` | Original gallery and preview image. |
| `2.jpg` and `7.jpg` | Programme imagery for Early Years and Primary. |
| `12.jpg` and `13.jpg` | Local homepage gallery and album. |
| `11.jpg` and `4.jpg` | Original gallery and Admissions imagery. |

| Source in sibling `NEW PICTURES/` | Use |
| --- | --- |
| `DSC_8782 copy.jpg`, `DSC_0568 copy.jpg` from the first school folder, and `UWEC/DSC_4623.JPG` from the second | Three homepage hero slides. |
| `DSC_0584 copy.jpg`, `DSC_0622 copy.jpg` from the first school folder | Homepage introduction and About story. |
| `UWEC/DSC_4418.JPG`, `UWEC/BAGIMU ALL/DSC_4346.JPG`, `UWEC/BAGIMU ALL/DSC_4244.JPG` from the first school folder | School Life and the updated gallery. |

Confirm publication permission for the selected pupil photos before enabling `SITE_PUPIL_PHOTOS_APPROVED`. Optimised versions are stored outside the web root. The crest and share card are public assets.

## Before launch

- Supply current intakes, dates, class ages, requirements, fees and available school services. Confirm continued use of the registration message in Filament.
- Confirm the map pin, office hours, any WhatsApp number and official social profiles.
- Approve privacy wording, the guardian declaration and retention periods for applications, enquiries, staff notes and CVs. Assign workspace roles and notification recipients.
- Verify the hosting account, queue, private storage and real mail delivery using the deployment runbook.
