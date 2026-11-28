# School content and approvals

The Phase 1 copy is based on the original WordPress home, about and contact pages in `BACKUP/bagimupreandpr_490.sql`. It includes the school’s founders, mission, motto, teaching philosophy and location. The phone number shown on the site appears in both the archived website and the 2024 admissions PDF. The directions link opens a map search for the school.

| Content | Confirmation still needed |
| --- | --- |
| School contact | Confirm the public phone, WhatsApp number, email address, office hours and a precise map pin. The archived pages and PDFs give differing secondary numbers and email addresses. |
| Admissions and programmes | Confirm current classes and ages, day or boarding options, intake dates, requirements, fees and guardian consent text. The 2024 PDF is a historical source. |
| School Life and About | Confirm current activities, facilities, pupil leadership information and any staff names, biographies and portraits for publication. |
| School news | Review the historical article and its ranking claim before migrating it. Retain the original date and verify the legacy redirect during migration. |
| Careers and privacy | Supply live vacancies, approved hiring requirements, and school-approved privacy information before accepting applications. Review ownership and distribution of the old staff enrolment form. |

## Photo inventory

| Source in sibling `PICTURES/` | Use |
| --- | --- |
| `1.jpg` | Entrance crop for the general campus image. Confirm the crop remains representative of the current entrance. |
| `3.jpg` | Homepage hero for local preview and approved publication. |
| `12.jpg` and `13.jpg` | Local homepage gallery and album. |
| `2.jpg` and `7.jpg` | Local Early Years and Primary imagery and album. |
| `11.jpg` and `4.jpg` | Local School Life and Admissions imagery. |

The school must confirm publication permission for the selected pupil photos. Optimised versions are stored outside the web root and are served in the local preview. Staging and production omit them until `SITE_PUPIL_PHOTOS_APPROVED` is enabled. The production homepage uses the entrance crop in the meantime. The crest and share card are public assets.

## Before enabling online forms

- Approve the guardian declaration, the privacy language shown on all three forms, the fields collected and the retention periods for submissions, notes and CVs.
- Confirm who should access each staff workspace and who receives admissions, recruitment and enquiry notifications.
- Supply the actual intake windows, classes and vacancy details. Confirm the approved public contact details and directions.
- Verify the cPanel worker, private storage and real mail delivery on the chosen hosting account.
