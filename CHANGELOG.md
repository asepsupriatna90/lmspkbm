# CHANGELOG

## [Unreleased]

### Documented
	- [2026-05-19] | DevOps | UPDATED | Established offline-first local Git workflow baseline: Laravel-standard `.gitignore` normalization, local artifact cleanup policy, branch strategy target (`main`/`develop`/`feature/*`), and rollback checkpoint/tag procedure. No remote connection performed.
	- [2026-05-19] | Code | FIXED | Removed placeholder '#' from `safe_route()` and updated core UI components (`pagination`, `quick-actions`, `table`, `breadcrumb`, `sidebar`) to render disabled states without `href="#"`. PHPUnit tests remain green.
	- [2026-05-19] | Documentation | UPDATED | Audit report, implementation status, development checklist, and roadmap synced to current project state and module activation metadata.
	- [2026-05-19] | Documentation | ADDED | Blueprint and documentation for GitHub-based System Update Engine, Deployment Guide, Versioning Standard, Backup & Rollback procedures, and Module/SystemUpdate skeleton.
	- [2026-05-19] | Code | ADDED | Admin route and UI for Update Manager (`admin.settings.update_manager.index`) and basic Version/Changelog check endpoints. Added `config/system_update.php` and Gate `manageSystemUpdate`.
	- [2026-05-19] | Code | ADDED | BackupService implementation: database dump (`mysqldump`) and storage archive (`storage.zip`) creation and restore helper (mysql client required). Conservative, requires system clients on host.
	- [2026-05-19] | Code | ADDED | AtomicDeployService: staging and atomic-swap helper for release archives (`Modules/SystemUpdate/Services/AtomicDeployService.php`). Uses safe-rename with copy fallback for environments where rename fails.
	- [2026-05-19] | Code | ADDED | RollbackService: restore release and backup helpers (`Modules/SystemUpdate/Services/RollbackService.php`).
	- [2026-05-19] | Code | CHANGED | GitUpdateService: added `downloadRelease()` and `verifySignature()` to fetch release artifacts and verify signatures using configured public key.
	- [2026-05-19] | Code | ADDED | OrchestratorService: safe prepare-and-stage workflow that downloads, verifies, stages, and creates backups without executing the final swap (`Modules/SystemUpdate/Services/OrchestratorService.php`).
	- [2026-05-19] | Code | CHANGED | SystemUpdateController: integrated `OrchestratorService` into `run()` to provide admin-triggered prepare-and-stage flow. Final atomic swap remains gated by `system_update.allow_atomic_swap` and requires explicit `confirm=yes`.
	- [2026-05-19] | Code | ADDED | Orchestrator audit logging: events written to `storage/app/system_update/logs.jsonl` for download/stage/backup/swap/rollback actions.
	- [2026-05-19] | Code | ADDED | Orchestrator audit logging: events written to `storage/app/system_update/logs.jsonl` for download/stage/backup/swap/rollback actions. ADDED DB audit table and Eloquent model (`system_update_audits`) for persistent audit records; Orchestrator now persists to DB with file-based fallback.
	- [2026-05-19] | Documentation | ADDED | New docs: `docs/SYSTEM_UPDATE_ENGINE.md`, `docs/DEPLOYMENT_GUIDE.md`, `docs/GITHUB_WORKFLOW.md`, `docs/VERSIONING_STANDARD.md`, `docs/BACKUP_RECOVERY_PLAN.md`, `docs/RELEASE_MANAGEMENT.md`.
	- [2026-05-19] | Code | ADDED | Created `Modules/Academic/Resources/views/admin/tahun-ajaran/page.blade.php` as SPMA pilot artifact (duplicate of existing index to preserve compatibility).
	- [2026-05-19] | Code | ADDED | Created `Modules/Academic/Resources/views/admin/semesters/page.blade.php` as SPMA pilot artifact (duplicate of existing index to preserve compatibility).
	- [2026-05-19] | Code | ADDED | Created `Modules/Academic/Resources/views/admin/pakets/page.blade.php` as SPMA pilot artifact (duplicate of existing index to preserve compatibility).
	- [2026-05-19] | Code | UPDATED | Switched Academic controllers to use SPMA `page.blade.php` views for `tahun-ajaran`, `semesters`, and `pakets` (pilot cutover). Controllers still preserve behavior and feature gates.
		- [2026-05-19] | Documentation | ADDED | Single Page Module Architecture (SPMA) rules added to `docs/MASTER_BLUEPRINT.md`, `AI_CONTEXT.md`, and `.github/copilot-instructions.md`; initial audit candidates recorded in `docs/AUDIT_REPORT.md`.
	- [2026-05-19] | Code | UPDATED | Converted CMS Pengumuman module to Single Page Module Architecture (SPMA) with Bootstrap 5 modal create/edit flows, preserving existing route names and controller actions.
	- [2026-05-19] | Code | UPDATED | Converted CMS Banner module to Single Page Module Architecture (SPMA) with Bootstrap 5 modal create/edit flows, removing legacy banner blades and preserving existing route names.
	- [2026-05-19] | Code | UPDATED | Consolidated CMS posts into SPMA: added `Modules/CMS/Resources/views/admin/posts/partials/form.blade.php` and `partials/modals.blade.php`, and included them in `posts/page.blade.php` to enable modal create/edit flows while preserving routes.
	- [2026-05-19] | Code | REMOVED | Deleted legacy blades `Modules/CMS/Resources/views/admin/posts/create.blade.php` and `Modules/CMS/Resources/views/admin/posts/edit.blade.php` after SPMA consolidation to avoid duplicate pages.
	- [2026-05-19] | Code | ADDED | Converted CMS categories to SPMA: added `Modules/CMS/Resources/views/admin/categories/partials/form.blade.php` and `partials/modals.blade.php`, replaced inline create UI with modal trigger in `categories/page.blade.php`.
	- [2026-05-19] | Code | ADDED | Converted CMS galleries to SPMA: added `Modules/CMS/Resources/views/admin/galleries/partials/form.blade.php` and `partials/modals.blade.php`, replaced inline create/edit blocks in `galleries/page.blade.php` and removed legacy blades.
	- [2026-05-19] | Code | ADDED | Converted CMS pages to SPMA: added `Modules/CMS/Resources/views/admin/pages/partials/form.blade.php` and `partials/modals.blade.php`, replaced page-level create/edit flows with modal triggers and removed legacy blades.
	- [2026-05-19] | Audit | REVIEWED | `UserManagement` admin user access UI verified SPMA-style (modal create/edit flows) in `resources/views/admin/users/admin/index.blade.php` — no conversion changes required.
	- [2026-05-19] | Audit | REVIEWED | `Reporting` module scanned: only placeholder dashboard (`Modules/Reporting/Resources/views/dashboard.blade.php`) — no SPMA conversion required at this phase.
	- [2026-05-19] | Audit | REVIEWED | `Website` module scanned: public-facing landing, galleries, announcements views in `Modules/Website/Resources/views` — no admin SPMA conversion required (handled via CMS module).
	- [2026-05-19] | Documentation | UPDATED | Marked Tahun Ajaran SPMA pilot conversion status in `docs/DEVELOPMENT_CHECKLIST.md` and `docs/IMPLEMENTATION_STATUS.md`.
	- [2026-05-19] | Documentation | UPDATED | Marked Tahun Ajaran SPMA pilot conversion status in `docs/DEVELOPMENT_CHECKLIST.md` and `docs/IMPLEMENTATION_STATUS.md`.
	- [2026-05-19] | Code | UPDATED | Converted Academic Tahun Ajaran CRUD to a single page module pattern with modal create/edit flows and a detail modal while preserving existing routes and controller actions.
	- [2026-05-19] | Code | UPDATED | Converted Academic Semester CRUD to SPMA pattern (index + modals + partials) and removed legacy create/edit/show blades.
	- [2026-05-19] | Code | UPDATED | Converted Academic Paket CRUD to SPMA pattern (index + modals + partials) and removed legacy create/edit/show blades.
	- [2026-05-19] | Code | REMOVED | Deleted legacy blades `Modules/Academic/Resources/views/admin/academic-calendars/index.blade.php`, `create.blade.php`, `edit.blade.php`, and `show.blade.php` after SPMA consolidation to avoid duplicate pages.
	- [2026-05-19] | Documentation | UPDATED | Recorded `academic-calendars` SPMA cutover in `docs/IMPLEMENTATION_STATUS.md` and `docs/DEVELOPMENT_CHECKLIST.md` (tests green).
	- [2026-05-19] | Code | UPDATED | Hardened legacy academic `jadwal` handlers in `Modules/Academic/Resources/views/admin/section.blade.php` to defer to SPMA `schedules` routes when available.
	- [2026-05-19] | Documentation | UPDATED | Recorded `schedules` SPMA consolidation and route-guard audit in `docs/IMPLEMENTATION_STATUS.md`.
	- [2026-05-19] | Code | REMOVED | Deleted legacy blades for `tahun-ajaran` index view; `page.blade.php` with partials/modals is canonical.
	- [2026-05-19] | Code | UPDATED | Guarded `Modules/Academic/Resources/views/admin/tahun-ajaran/partials/form.blade.php` action generation with `Route::has()` to prevent RouteNotFoundException in tests.
	- [2026-05-19] | Code | REMOVED | Deleted legacy blade `Modules/Academic/Resources/views/admin/pakets/index.blade.php` after SPMA consolidation to avoid duplicate pages.
	- [2026-05-19] | Documentation | UPDATED | Recorded `pakets` SPMA cutover in `docs/IMPLEMENTATION_STATUS.md` and `docs/DEVELOPMENT_CHECKLIST.md` (tests green).
	- [2026-05-19] | Code | UPDATED | Converted Academic Mata Pelajaran (Subjects) to Single Page Module Architecture (SPMA) with modal create/edit/view flows and removed legacy blades.
	- [2026-05-19] | Code | REMOVED | Deleted legacy blades `Modules/Academic/Resources/views/admin/kelas/index.blade.php`, `create.blade.php`, `edit.blade.php`, and `show.blade.php` after SPMA consolidation to avoid duplicate pages.
	- [2026-05-19] | Documentation | UPDATED | Recorded `kelas` SPMA cutover in `docs/IMPLEMENTATION_STATUS.md` and `docs/DEVELOPMENT_CHECKLIST.md` (tests green).
	- [2026-05-19] | Code | REMOVED | Deleted legacy blades `Modules/Academic/Resources/views/admin/subjects/index.blade.php`, `create.blade.php`, `edit.blade.php`, and `show.blade.php` after SPMA consolidation to avoid duplicate pages.
	- [2026-05-19] | Documentation | UPDATED | Recorded `subjects` SPMA cutover in `docs/IMPLEMENTATION_STATUS.md` and `docs/DEVELOPMENT_CHECKLIST.md` (tests green).
	- [2026-05-19] | Code | ADDED | Created `Modules/Academic/Resources/views/admin/schedules/page.blade.php` as SPMA artifact (consolidated index/create/edit/show into single page with modals).
	- [2026-05-19] | Code | UPDATED | Switched `Modules\Academic\Http\Controllers\Admin\ScheduleController` to return SPMA `page.blade.php` and pass modal state to preserve existing routes and behaviors.
	- [2026-05-19] | Code | REMOVED | Deleted legacy blades `Modules/Academic/Resources/views/admin/schedules/index.blade.php`, `create.blade.php`, `edit.blade.php`, and `show.blade.php` after SPMA consolidation to avoid duplicate pages.
	- [2026-05-19] | Code | ADDED | Created `Modules/Academic/Resources/views/admin/academic-calendars/page.blade.php` as SPMA artifact (consolidated index/create/edit/show into single page with modals).
	- [2026-05-19] | Code | UPDATED | Switched `Modules\Academic\Http\Controllers\Admin\AcademicCalendarController` to return SPMA `page.blade.php` and pass modal state to preserve existing routes and behaviors.
	- [2026-05-19] | Documentation | UPDATED | Corrected installation status in feature gate, license, and database blueprint docs; updated CBT concurrency status and known issues to match runtime routing.
	- [2026-05-19] | Documentation | UPDATED | Marked `docs/FEATURE_GATE_MATRIX.md`, `docs/CBT_CONCURRENCY_STRATEGY.md`, and `docs/KNOWN_ISSUES.md` as reviewed and synced in development checklist.
	- [2026-05-18] | Documentation | ADDED | Full enterprise documentation structure with UI/UX, Installer, Module Blueprints, and Maintenance documentation
	- [2026-05-18] | Installer | ADDED | Installer-first architecture with school setup wizard and free-license activation system
	- [2026-05-18] | Code | UPDATED | Extended installation workflow to validate .env presence, database connectivity, and core table readiness before allowing app access; installer now accepts DB configuration during setup.
	- [2026-05-18] | Audit | VERIFIED | Confirmed `license.upgrade` route, installation wizard middleware, and premium gating flows; Laravel route and config cache both succeed.
	- [2026-05-18] | Code | FIXED | Corrected Blade `@includeWhen` usage in `resources/views/layouts/app.blade.php` so layout no longer passes boolean merge data and no longer throws `array_merge()` errors.
	- [2026-05-18] | Code | FIXED | Initialized `$attributes` in `resources/views/components/sidebar-dynamic.blade.php` so the dynamic sidebar component can render when included via layout helpers.
	- [2026-05-18] | Code | FIXED | Corrected Navigation facade class alias in `config/app.php` and renamed `app/Facades/NavigationFacade.php` to `Navigation.php` so `Navigation::...` calls resolve correctly.
	- [2026-05-18] | Documentation | DOCUMENTED | Added modular documentation structure and audit tracking files for blueprint compliance.
	- [2026-05-18] | Code | FIXED | Protected `siswa.cbt` route with `license.valid` and `plan.check:cbt` middleware to enforce CBT premium gating.
	- [2026-05-18] | Code | FIXED | Enforced domain and installation binding validation for cached license checks in offline mode.
	- [2026-05-18] | Test | ADDED | Added regression coverage for `siswa.cbt` route middleware protection in route protection tests.
	- [2026-05-18] | Documentation | ADDED | Created root `DEVELOPMENT_CHECKLIST.md` as required developer tracking documentation.
	- [2026-05-18] | Documentation | CLEANUP | Condensed `docs/MASTER_BLUEPRINT.md` into a high-level overview and referenced focused canonical docs for rules and enforcement.
	- [2026-05-18] | Documentation | CLEANUP | Consolidated documentation into canonical root `docs/` files and prepared legacy subfolder cleanup of docs/core, docs/system, docs/ui, docs/database, docs/maintenance, and docs/modules.
	- [2026-05-18] | Code | ADDED | Implemented `Modules/Installation` with first-run setup wizard, installation record persistence, and installation check middleware for `web` and `api` requests.
	- [2026-05-18] | Code | ADDED | Expanded installer wizard to capture institution branding, general settings, and optional premium license upload; falls back to a default free license when no `.lic` is provided.
	- [2026-05-18] | Code | UPDATED | Enabled `Installation` module in `modules_statuses.json` so installation provider and migrations are loaded.
	- [2026-05-18] | Test | ADDED | Added `tests/Feature/InstallationSetupTest.php` to validate installation wizard access and installation middleware behavior.
	- [2026-05-18] | Documentation | AUDIT | Confirmed CBT route gating in `routes/cbt.php` and flagged Tailwind remnants in `Modules/Website/Resources/views/layouts`.
	- [2026-05-18] | Documentation | UPDATED | Added installation system and license activation rules to `docs/MASTER_BLUEPRINT.md`, `docs/ARCHITECTURE_RULES.md`, `docs/LICENSE_SYSTEM.md`, `docs/DATABASE_BLUEPRINT.md`, `docs/DATABASE_CONVENTIONS.md`, `docs/FEATURE_GATE_MATRIX.md`, `docs/ROADMAP.md`, and `AI_CONTEXT.md`.
	- [2026-05-18] | Code | FIXED | Synced admin LMS placeholder routes (`admin/pembelajaran/quizzes`, `progress`, `grades`, `certificates`) to `Modules\LMS\Http\Controllers\PortalController`.
	- [2026-05-19] | Code | ADDED | License activation UI and upload handler: added `license.activate` route, upload form in `Modules/License/Resources/views/upgrade.blade.php`, and activation handler in `Modules/License/Http/Controllers/LicenseController.php`.
	- [2026-05-18] | Code | FIXED | Enforced `license.valid` and `plan.check:lms` middleware on LMS route groups for admin, tutor, and siswa portals.
	- [2026-05-18] | Code | FIXED | Added `has_lms` plan support in subscription model and license test fixtures so LMS feature gating resolves correctly at runtime.
	- [2026-05-18] | Code | FIXED | Added missing `fakerphp/faker` development dependency for PHPUnit factory usage.
	- [2026-05-18] | Code | FIXED | Robustified license validator relation loading to tolerate mocked License models in tests.
	- [2026-05-18] | Code | FIXED | Enforced installation binding in license validation and preserved `installation_id` when saving activated licenses.
	- [2026-05-18] | Code | FIXED | Added `installation_id` field to license schema and fixed license factory support for plan payloads in tests.
	- [2026-05-18] | Code | FIXED | Normalized FeatureGate limit resolution so `max_*` resources fallback to configured free limits.
	- [2026-05-18] | Database | FIXED | Added migration to add `deleted_at` soft-delete column to `exam_temp_answers` to align CBT models with soft delete conventions.
	- [2026-05-18] | Code | FIXED | Corrected custom plan factory defaults so free plan feature flags and numeric limit enforcement behave correctly in FeatureGate.
	- [2026-05-18] | Code | FIXED | Aligned `installations` schema with database conventions by adding soft deletes and enum status.
	- [2026-05-18] | Code | UPDATED | `license.valid` and `plan.check` middleware now redirect web users to the premium upgrade page instead of aborting with a raw 403.
	- [2026-05-18] | Test | ADDED | Added `tests/Feature/LicenseMiddlewareResponseTest.php` to validate license and plan middleware redirect flows.
	- [2026-05-18] | Test | ADDED | Added coverage for `plan.check:lms` upgrade redirect when LMS is locked by plan.
	- [2026-05-18] | Test | FIXED | Updated CBT autosave test to use the array cache store instead of unsupported `Cache::fake()`.
	- [2026-05-18] | Test | ADDED | Added feature test coverage for LMS route protection and controller actions on admin/tutor/student portals.
	- [2026-05-18] | Code | FIXED | Activated admin sidebar by using the dedicated `components.sidebar.admin` component in the core admin layout.
	- [2026-05-18] | Code | UPDATED | Standardized `Modules/Academic/Resources/views/admin/semesters/index.blade.php` UI to match core admin layout and admin data table patterns.
	- [2026-05-18] | Code | UPDATED | Standardized `Modules/Academic/Resources/views/admin/pakets/index.blade.php` UI with core admin layout, `x-card`, and `x-data-table` patterns.
	- [2026-05-18] | Code | UPDATED | Standardized `Modules/Academic/Resources/views/admin/kelas/index.blade.php` UI with core admin layout, `x-card`, and `x-data-table` patterns.
	- [2026-05-18] | Code | UPDATED | Standardized `Modules/Academic/Resources/views/admin/kelas/create.blade.php` UI to use `core::layouts.admin` and consistent admin form layout.
	- [2026-05-18] | Code | UPDATED | Standardized `Modules/Academic/Resources/views/admin/semesters/create.blade.php` UI to use `core::layouts.admin` and consistent admin form layout.
	- [2026-05-18] | Code | UPDATED | Converted Academic create screens for Paket, Semester, and Kelas into popup-style modal forms while preserving admin layout consistency.
	- [2026-05-18] | Code | FIXED | Removed duplicate admin route registration from `Modules\Academic` and `Modules\CMS` service providers so centralized `routes/admin.php` is authoritative and route caching succeeds.
	- [2026-05-18] | Code | FIXED | Removed Tailwind CDN references from `Modules/Website` and `Modules/CMS` public layouts and extended `public/css/theme.css` compatibility helpers.
	- [2026-05-18] | Code | FIXED | Replaced placeholder `href="#"` in `resources/views/components/admin-navbar.blade.php` with canonical `admin.dashboard` route.
	- [2026-05-18] | Code | FIXED | Corrected `Modules/Academic/Models/Subject.php` so the `SoftDeletes` trait import and `fillable` array are valid PHP.
	- [2026-05-18] | Code | FIXED | Loaded `Modules/Academic/Routes/web.php` from `Modules\Academic\Providers\AcademicServiceProvider.php` to register Academic admin resource routes.
	- [2026-05-18] | Code | FIXED | Re-enabled `Modules/Academic/Routes/admin.php` in `Modules\Academic\Providers\AcademicServiceProvider.php` so `admin.academic.tahun-ajaran.*` routes register and the Tahun Ajaran admin menu becomes available.
	- [2026-05-18] | Code | FIXED | Fixed admin Academic route naming in `Modules/Academic/Routes/web.php` so resource routes resolve to `admin.subjects.*`, `admin.schedules.*`, and `admin.academic-calendars.*`.
	- [2026-05-18] | Code | FIXED | Updated `Modules/Academic/Http/Requests/SubjectRequest.php` unique validation to use the subject model's `id` when editing.
	- [2026-05-18] | Code | FIXED | Corrected Academic menu route definitions in `app/Services/NavigationService.php` to use `admin.academic.*`, `admin.subjects.*`, and `admin.schedules.*`.
	- [2026-05-18] | Code | FIXED | Updated legacy Academic placeholder routes in `Modules/Academic/Routes/admin.php` to redirect old `admin.academic.mapel`, `admin.academic.jadwal`, and `admin.academic.kalender` paths to current resource routes.
	- [2026-05-18] | Code | FIXED | Updated `config/navigation.php` Academic menu entries to point to current routes `admin.subjects.index`, `admin.schedules.index`, and `admin.academic-calendars.index`.
	- [2026-05-18] | Code | FIXED | Corrected Academic admin controller redirects from `academic.admin.*` to `admin.academic.*` for students, tutors, and supervisors.
	- [2026-05-18] | Code | FIXED | Synced LMS admin routes in `routes/admin.php` to `Modules\LMS` controllers and wired student/tutor LMS routes in `routes/tutor.php` and `routes/siswa.php`.
	- [2026-05-18] | Code | FIXED | Updated CBT admin routes in `routes/cbt.php` to controller-based actions for dashboard, exams, question banks, tokens, and results.
	- [2026-05-18] | Code | FIXED | Wired admin user student/tutor routes in `routes/admin.php` to `Modules\Academic` controllers and aligned enrollment routes to `Modules\Enrollment` controllers.
	- [2026-05-18] | Code | FIXED | Hardened CBT migration to safely dedupe duplicate `exam_answers` and `exam_attempts.submission_hash` entries instead of throwing exceptions during migration.
	- [2026-05-18] | Code | FIXED | Implemented breadcrumb extraction in `NavigationService::getBreadcrumbs()` to generate breadcrumbs from current route and menu config.
	- [2026-05-18] | Code | FIXED | AcademicYearService now throws `ValidationException` with field messages for validation errors (name uniqueness, format, delete constraints) to align with request validation flows.
	- [2026-05-18] | Code | FIXED | Academic user creation now generates secure random passwords for Students/Tutors/Supervisors instead of using a fixed default password. Password is hashed before storing. (Consider emailing or showing to admin separately.)

### Phase 7 - LEGACY CLEANUP FINAL (2026-05-17)
### Changed
	- Removed active legacy admin.website.* route registrations from routes/admin.php; legacy definitions are now archived only.
	- Updated RouteAliasService to map legacy admin.website.* names to canonical admin.cms.* and admin.settings.website routes.
	- Updated NavigationService website menu entries to use canonical admin.cms.* route names and active patterns.
	- Updated CMS public route documentation comment in routes/cms.php to reflect admin.cms.* admin routing.
	- Reconciled exported route artifacts and audit reports to remove stale admin.website.* references after canonical admin.cms.* activation.
	- Generated LEGACY_CLEANUP_FINAL_REPORT.json documenting final Phase 7 cleanup status.
### Verified
	- Confirmed no active admin.website.* routes remain in the active route registry.
	- Documented final audit implementation status, readiness scoring, and roadmap in `docs/AUDIT_REPORT.md`.
	- Added refactor documentation section to `docs/AUDIT_REPORT.md` based on the latest audit findings.

### Phase 6 - NORMALISASI FINAL (2026-05-17)
### Added
	- Created canonical admin.cms.* route group in routes/admin.php with 18 routes.
	- Added comprehensive route mapping for all CMS resources (posts, announcements, categories, pages, banners, gallery).
### Changed
	- Updated Modules/CMS/Routes/admin.php to use canonical admin.cms.* namespace.
	- Updated CMS admin dashboard to reference admin.cms.posts.index (canonical route).
	- Maintained admin.website.* routes in routes/admin.php for backward compatibility (Phase 7 cleanup).
### Removed
	- Removed legacy route fallback patterns from active codebase (Phase 5).
### Archived
	- Archived legacy admin.website.* route group definition to ARCHIVE/legacy_cleanup/routes_admin_website_legacy.php.
	- Generated FINAL_REFACTOR_SUMMARY.json with complete Phase 6 audit trail.

## [Previous]

### Phase 5 - CLEAN LEGACY SYSTEM (2026-05-17)
### Removed
	- Removed Route::has() fallback logic from CMS controllers (AnnouncementController, PostController).
	- Removed legacy route fallback patterns from all CMS blade templates (announcements, posts).
	- Removed legacy admin.website.* navigation references (categories, gallery, pages, banners).
### Updated
	- Updated AnnouncementController redirects to use canonical admin.cms.announcements.* routes only.
	- Updated PostController redirects to use canonical admin.cms.posts.* routes only.
	- Updated config/navigation.php to point Website submenu to canonical admin.cms.* routes.
	- Generated LEGACY_CLEANUP_REPORT.json documenting all Phase 5 cleanup actions.

## [Previous]
### Added
	- Update: Mapping dan audit seluruh route LMS (siswa.lms.*, tutor.lms.*) ke module LMS (PHASE 4).
### Changed
	- Refine BOOT_MINIMAL_RESTORE_MAP route sources to actual admin, website, CMS, and settings route files.
	- Add required module provider metadata to BOOT_MINIMAL_RESTORE_MAP for restore dependency tracking.
	- Capture current required module activation statuses in BOOT_MINIMAL_RESTORE_MAP.
	- Add required module registration source metadata to BOOT_MINIMAL_RESTORE_MAP.
	- Clarify Website provider registration path and minimal boot restore load order in BOOT_MINIMAL_RESTORE_MAP.
	- Verify all minimal boot route names are registered in runtime route list.
	- Fix `config/logging.php` deprecations config to Laravel 8 expected string value and remove CLI route:list warnings.
- Update: Record LMS module runtime route validation as partial in MODULE_RESTORE_STATUS.json and document central route-file placeholder registration for safe Phase 4 activation.
