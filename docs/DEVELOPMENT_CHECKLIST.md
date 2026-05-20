# DEVELOPMENT CHECKLIST — PKBM Smart Learning Platform

Dokumen ini adalah daftar tugas dan status untuk pengembangan, audit, dan standardisasi dokumentasi.

## Checklist Utama
 - [x] Audit Website module (public pages only; no admin SPMA changes)
- [ ] Audit CRUD sederhana
- [ ] Audit reusable component
- [ ] Audit modal duplicate
- [ ] Audit form duplicate
- [x] Convert Tahun Ajaran
 - [x] Convert Semester
- [x] Convert Paket
 - [x] Convert Paket
- [ ] Convert Mata Pelajaran
 - [x] Convert Mata Pelajaran
- [x] Convert Pengumuman
- [x] Convert Banner
- [x] Convert Schedules
 - [x] Convert Posts
- [ ] Convert Settings
 - [x] License activation UI (upload .lic) implemented
- [ ] Standardize Bootstrap UI
- [ ] Remove Tailwind leftovers
- [ ] Update UI documentation
 - [x] Remove placeholder `href="#"` usage and update core components to render disabled states without `#` (pagination, quick-actions, table, breadcrumb, sidebar)
- [ ] Update architecture documentation
 - [x] Convert User Management (reviewed; modal flows already implemented)
 - [x] Audit Reporting module (placeholder only; no conversion needed)

 - [x] Convert Academic Calendars

## Status Dokumentasi
- [x] Root `README.md` diperbarui dengan peta dokumentasi.
- [x] `AI_CONTEXT.md` diperbarui dengan mandatory reading order.
- [x] `.github/copilot-instructions.md` diperbarui dengan enforcement rules.
- [x] Struktur dokumentasi final dibentuk di `docs/`.
- [x] `docs/FEATURE_GATE_MATRIX.md` reviewed and synced with actual premium route gating.
- [x] `docs/CBT_CONCURRENCY_STRATEGY.md` reviewed and matched to runtime autosave endpoints.
- [x] `docs/KNOWN_ISSUES.md` expanded with module-specific gaps.

## Current Priorities
1. Stabilize Phase 1 implementation before moving to Phase 4/5 enhancements.
2. Keep all documentation updates aligned with `CHANGELOG.md`.
3. Track module readiness in `docs/IMPLEMENTATION_STATUS.md`.
4. Audit and remove stale legacy docs from outside `docs/` root.
5. Preserve free mode and installer-first behavior in all code changes.

## Panduan Update
- Tambahkan entri baru di `CHANGELOG.md` untuk setiap perubahan besar.
- Perbarui `docs/IMPLEMENTATION_STATUS.md` setiap selesai fitur utama.
- Perbarui dokumentasi spesifik jika ada rule atau flow baru.
- Untuk penyesuaian dokumentasi, gunakan format ringkas dan jangan duplikasi konten di banyak dokumen.

## Academic SPMA Pilot (May 19, 2026)

- Pilot scope: consolidate `tahun-ajaran`, `semesters`, and `pakets` in `Modules/Academic` to SPMA.
- Pre-conditions: no DB changes, preserve controllers/routes/policies, run QA on dev/staging.
- Post-steps: update `CHANGELOG.md`, `docs/IMPLEMENTATION_STATUS.md`, and `docs/AUDIT_REPORT.md` after completion.
 - Post-steps: update `CHANGELOG.md`, `docs/IMPLEMENTATION_STATUS.md`, and `docs/AUDIT_REPORT.md` after completion. (DONE: CHANGELOG & IMPLEMENTATION_STATUS updated for `pakets` on 2026-05-19)
 - Post-steps: update `CHANGELOG.md`, `docs/IMPLEMENTATION_STATUS.md`, and `docs/AUDIT_REPORT.md` after completion. (DONE: CHANGELOG & IMPLEMENTATION_STATUS updated for `pakets` on 2026-05-19)
 
## Academic SPMA — Subjects

- Status: COMPLETED — SPMA `subjects` implemented with `page.blade.php` and partials/modals; legacy blades removed and controllers return modal state.
- Verification: test-suite green (52 tests, 138 assertions).

## Academic SPMA — Kelas

- Status: COMPLETED — SPMA `kelas` implemented with `page.blade.php` and `partials/modals.blade.php`; legacy blades removed and `KelasController` updated to return consolidated page with modal state.
- Verification: test-suite green (52 tests, 138 assertions).

## Academic SPMA — Academic Calendars

- Status: COMPLETED — SPMA `academic-calendars` implemented with `page.blade.php` and partials/modals; legacy blades removed and controller returns consolidated page with modal state.
- Verification: test-suite green (52 tests, 138 assertions).

## System Update & Deployment Checklist (New)

- [ ] Deployment architecture documented (`docs/DEPLOYMENT_GUIDE.md`)
- [ ] GitHub workflow documented (`docs/GITHUB_WORKFLOW.md`)
- [ ] System update engine documented (`docs/SYSTEM_UPDATE_ENGINE.md`)
- [ ] Backup strategy documented (`docs/BACKUP_RECOVERY_PLAN.md`)
- [ ] Rollback strategy documented (`docs/BACKUP_RECOVERY_PLAN.md` + module tests)
- [ ] Versioning system documented (`docs/VERSIONING_STANDARD.md`)
- [ ] Hosting compatibility documented (Rumahweb, SSH, Git, VPS)
- [ ] Modules/SystemUpdate scaffold implemented and audited

- [x] Modules/SystemUpdate scaffold implemented and audited
- [x] Added admin routes and Update Manager UI (`admin.settings.update_manager.index`)
- [x] Added `config/system_update.php` and Gate `manageSystemUpdate`

- [x] Implement basic BackupService (DB dump + storage archive + restore) — requires system clients
- [x] Implement atomic swap deployment & safe runner (staging + atomicSwap helper)

## Local Git Workflow (Offline First) — May 19, 2026

- [x] Audit git readiness (status, branch topology, remote state)
- [x] Normalize `.gitignore` for Laravel standard + local generated artifacts
- [x] Remove untracked local audit artifacts from workspace root
- [x] Prepare local rollback checkpoint tag strategy
- [x] Align branch strategy target: `main`, `develop`, and `feature/*`
- [x] Keep repository offline-first (no remote binding during setup)
