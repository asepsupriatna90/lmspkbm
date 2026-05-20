- Update: Finalized SPMA consolidation for `schedules` (jadwal). Hardened legacy `section.blade.php` handlers to use guarded `Route::has()` checks for `admin.academic.jadwal.*` routes and prefer the canonical `Modules/Academic/Resources/views/admin/schedules/page.blade.php` with partials. QA passed and test-suite verified green on dev (52 tests).

- Update: Finalized SPMA consolidation for `tahun-ajaran` (academic years). Removed legacy `index.blade.php` and ensured `page.blade.php` with partials is canonical. Guarded form action generation in `partials/form.blade.php` with `Route::has()`. QA passed and test-suite verified green on dev (52 tests).
# IMPLEMENTATION STATUS — PKBM Smart Learning Platform

Dokumen ini melacak status implementasi aktual terhadap blueprint, modul, dan dokumentasi.

## 1. Ringkasan Status Modul
| Subsystem | Blueprint Phase | Actual Implementation | Status | Notes |
|---|---|---|---|---|
| Installer-first flow | Phase 0 | Implemented | ✅ IMPLEMENTED | First-run install wizard dengan `system_installations`, `.env` dan DB readiness checks.
| License validation | Phase 1 | Implemented | ✅ IMPLEMENTED | RSA license, domain binding, installation binding, anti-time-travel.
| Core | Phase 1 | Implemented | ✅ IMPLEMENTED | Core auth, role middleware, navigation, and base layout.
| Academic | Phase 1 | Partial | 🟨 PARTIAL | CRUD and admin UI aktif; Tahun Ajaran, Semester, Paket, dan Mata Pelajaran SPMA conversions implemented; route/menu cleanup needed.
| CMS | Phase 1 | Partial | 🟨 PARTIAL | Canonical `admin.cms.*` routes aktif; Pengumuman dan Banner SPMA conversions completed; public website module belum diaktifkan.
| LMS | Phase 4 | Partial | 🟨 PARTIAL | Route protection and feature gating active for admin/tutor/siswa.
| CBT | Phase 5 | Partial | 🟨 PARTIAL | Admin and siswa routes protected; autosave and submit API exist.
| Settings | Phase 1 | Implemented | ✅ IMPLEMENTED | Basic settings routes and admin pages available.
| Website | Phase 3 | Planned | 📋 PLANNED | Public website layout and module not yet fully activated.
| Media | Phase 2 | Planned | 📋 PLANNED | Module disabled in `modules_statuses.json`.
| Notification | Phase 2 | Planned | 📋 PLANNED | Module disabled in `modules_statuses.json`.
| Reporting | Phase 6 | Planned | 📋 PLANNED | Reporting module not enabled and documentation pending.
| Subscription | Phase 2 | Planned | 📋 PLANNED | Module disabled in `modules_statuses.json`.
| Billing | Phase 2 | Planned | 📋 PLANNED | Module disabled in `modules_statuses.json`.

## 2. Documentation Status
- DONE: `docs/MASTER_BLUEPRINT.md`, `docs/ARCHITECTURE_RULES.md`, `docs/INSTALLATION_SYSTEM.md`, `docs/LICENSE_SYSTEM.md`
- IN PROGRESS: `docs/UI_UX_STANDARD.md`, `docs/COMPONENT_STANDARD.md`, `docs/AUDIT_REPORT.md`, `docs/IMPLEMENTATION_HANDBOOK.md`
- NEEDS REVIEW: `docs/TECHNICAL_DEBT.md`, `docs/KNOWN_ISSUES.md`

## 3. Implementation Notes
- Installer middleware is wired in `app/Http/Kernel.php` for `web` and `api`.
- License middleware is available as `license.valid` and `plan.check`.
- LMS and CBT feature gating is enforced in `routes/admin.php`, `routes/tutor.php`, `routes/siswa.php`, and `routes/cbt.php`.
- CMS canonical admin routes are active, but the public website module remains disabled.
- Reporting and analytics remain future-phase work; label as `PLANNED` until active routes or services exist.

## 4. Next Focus
- Audit remaining LMS/CBT route coverage for premium gating.
- Stabilize Academic route/menu consistency.
- Verify Bootstrap 5 UI migration for public layouts and remove Tailwind remnants.
- Document feature gate behavior per plan in `docs/FEATURE_GATE_MATRIX.md`.
- Keep all documentation updates synchronized with `CHANGELOG.md` and `docs/AUDIT_REPORT.md`.

- Update: [2026-05-19] Git local/offline workflow hardened for future GitHub sync. Standardized `.gitignore` for Laravel-first repository hygiene, added local audit artifact ignore rules, and formalized branch strategy target (`main`/`develop`/`feature/*`) without attaching remote.

- Update: License activation UI (upload `.lic`) added to `license.upgrade` page with admin-protected activation handler at `license.activate`. Settings panel upload remains available for admin as well.

- Update: [2026-05-19] Removed placeholder `'#'` returned by `safe_route()` and updated core UI components (`resources/views/components/pagination.blade.php`, `quick-actions.blade.php`, `table.blade.php`, `breadcrumb.blade.php`, `sidebar.blade.php`) to render disabled states without injecting `href="#"`. This aligns with `docs/UI_UX_STANDARD.md` rule forbidding `href="#"`. PHPUnit tests green after change.

- Update: SPMA artifacts created for Academic `tahun-ajaran`, `semesters`, `pakets`, `schedules`, and `academic-calendars` (consolidated `page.blade.php` added for `schedules` and `academic-calendars`). Controllers (`ScheduleController`, `AcademicCalendarController`) now return the consolidated SPMA views and pass modal context; controllers preserve existing routes and behavior.
- Planned: Academic SPMA pilot (Tahun Ajaran, Semesters, Pakets, Schedules, AcademicCalendars) — view consolidation to reduce duplicate blades and improve SPMA compliance. See `docs/AUDIT_REPORT.md` for plan details.

- Update: Finalized SPMA cutover for `schedules` — legacy `index/create/edit/show` blades removed and `page.blade.php` is canonical. QA passed on dev and controllers remain unchanged.

- Update: Finalized SPMA cutover for `pakets` — legacy `index.blade.php` removed and `page.blade.php` is canonical. QA passed and test-suite verified green on dev (52 tests).

- Update: Finalized SPMA cutover for `subjects` — legacy `index/create/edit/show` blades removed and `page.blade.php` with partials/modals is canonical. QA passed and test-suite verified green on dev (52 tests).

- Update: Finalized SPMA cutover for `kelas` — legacy `index/create/edit/show` blades removed and `page.blade.php` with partials/modals is canonical. QA passed and test-suite verified green on dev (52 tests).

- Update: Finalized SPMA cutover for `academic-calendars` — legacy `index/create/edit/show` blades removed and `page.blade.php` with partials/modals is canonical. QA passed and test-suite verified green on dev (52 tests).

- Update: Finalized SPMA consolidation for `schedules` (jadwal). Hardened legacy `section.blade.php` handlers to use guarded `Route::has()` checks for `admin.academic.jadwal.*` routes and prefer the canonical `Modules/Academic/Resources/views/admin/schedules/page.blade.php` with partials. QA passed and test-suite verified green on dev (52 tests).

## 5. SPMA Conversion Status Keys
- Single Page Converted — module converted to SPMA and audited.
- Legacy CRUD Structure — module still uses separate create/edit pages.
- Need Refactor — module requires refactor to meet SPMA rules.
- UI Standardized — module UI matches `docs/UI_UX_STANDARD.md`.
- Bootstrap Standardized — module UI uses Bootstrap 5 only and no Tailwind remnants.

## System Update Engine Implementation Status

- Module `Modules/SystemUpdate` — SCAFFOLD created (services + controller + view) — STATUS: 🟨 PARTIAL
- Docs added: `docs/SYSTEM_UPDATE_ENGINE.md`, `docs/DEPLOYMENT_GUIDE.md`, `docs/GITHUB_WORKFLOW.md`, `docs/VERSIONING_STANDARD.md`, `docs/BACKUP_RECOVERY_PLAN.md` — STATUS: ✅ DOCUMENTED
- Next steps: implement GitHub API integration, secure signature verification, implement atomic swap deployment strategy, add configuration `config/system_update.php`, and create UI entries under Dashboard → System → Update Manager.

- Completed: added `config/system_update.php`, Gate `manageSystemUpdate`, admin routes and Update Manager UI scaffold. STATUS: 🟩 PROVISIONAL
- Next steps: implement GitHub API integration in `Modules/SystemUpdate/Services/GitUpdateService.php`, add backup orchestration in `BackupService`, and create `config/system_update.php` runtime validation and admin policy for update actions.

- Completed: basic backup orchestration implemented in `Modules/SystemUpdate/Services/BackupService.php` (DB dump + storage archive + restore). STATUS: 🟩 PROVISIONAL
- Note: BackupService relies on system `mysqldump`/`mysql` clients and `ZipArchive` PHP extension. Shared hosting environments without CLI clients require alternative manual backup steps; this is documented in `docs/BACKUP_RECOVERY_PLAN.md`.

- Completed: `Modules/SystemUpdate/Services/AtomicDeployService.php` added to stage release archives and perform atomic swaps. STATUS: 🟩 PROVISIONAL
- Note: Atomic swap uses `rename()` and falls back to recursive copy when rename fails (Windows/shared hosting). This is conservative and requires careful testing on target hosts.

- Completed: `Modules/SystemUpdate/Services/OrchestratorService.php` added. STATUS: 🟩 PROVISIONAL
- Note: Orchestrator performs download, signature verification, staging and backups but does not perform the final swap automatically. Final swap must be executed by admin-triggered action.

- Update: Added persistent DB audit table `system_update_audits` and Eloquent model `Modules\SystemUpdate\Entities\SystemUpdateAudit`. `OrchestratorService` now writes audit records to DB with JSONL fallback for environments without DB access. STATUS: 🟩 PROVISIONAL
