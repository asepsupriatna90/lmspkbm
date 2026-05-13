# Academic Module Blueprint

## Scope
Blueprint database dan model untuk struktur akademik PKBM.

## Entities
- TahunAjaran
- Semester
- Paket
- Kelas

## Rules
- Create migrations only.
- Define relationships only.
- No CRUD UI yet.
- No enrollment/LMS/CBT logic.

## Future CRUD Notes
- Tahun Ajaran: list, create, edit, activate, deactivate
- Semester: linked to active tahun ajaran
- Paket: static PKBM package master data
- Kelas: linked to paket, semester, tutor
