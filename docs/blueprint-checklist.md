# PKBM THI Platform — Blueprint Implementation Checklist

**Last Updated:** May 13, 2026  
**Current Phase:** 1 → 2  

Audit result: see `AUDIT_BLUEPRINT_COMPLIANCE.md` for a concise findings summary and critical action items.

## Audit Summary (13 May 2026)

- **Compliance snapshot:** Core & Academic foundations largely implemented, multiple Phase-2 features present. Several modules and database tables required by `MASTER_BLUEPRINT.md` are missing or incomplete.
- **Critical non-compliance (action required):** `License`, `Subscription`, and `Billing` modules are not present in `Modules/` (required for license gating and plan management). CBT security tables `exam_tokens`, `exam_monitorings`, and `exam_logs` are missing. These gaps block Phase-5 CBT completeness and license-based feature gating.
- **CBT status:** `Modules/CBT` contains `exams`, `questions`, `exam_sessions`, and `exam_results` but controllers and monitoring features are placeholder-only. Current `exam_results` schema is per-question (existing) and does not implement the canonical attempt-level `exam_attempts` design in the blueprint.
- **Immediate recommended actions:**
  - Create `Modules/License`, `Modules/Subscription`, and `Modules/Billing` modules (migrations, models, providers) as per `MASTER_BLUEPRINT.md`.
  - Add CBT tables: `exam_tokens`, `exam_monitorings`, `exam_logs`, and refactor attempts schema toward `exam_attempts` + `exam_answers` to align with blueprint.
  - Replace placeholder CBT controllers with implementation that emits monitoring logs and token validation for `pengawas` workflows.
  - Add automated checks in CI to ensure required modules/tables exist before Phase gates.

-- Audit performed: repository scan comparing `MASTER_BLUEPRINT.md` against actual `Modules/`, migrations, and key routes/controllers.


---

## NOTATION

- `[x]` = Fully implemented & working
- `[-]` = Partially implemented or in progress
- `[ ]` = Not started / placeholder only
- `[⚠️]` = Implemented but has issues
- `[❌]` = Blocked / broken

---

# PHASE 1 — FOUNDATION & ARCHITECTURE

## Core Setup

- [x] Laravel 8.83.* installed
- [x] Laravel Breeze (Blade) installed
- [x] Tailwind CSS configured
- [x] Alpine.js included
- [x] nwidart/laravel-modules 9.* installed
- [x] Composer autoload (psr-4) for Modules/

## Modular Structure

- [x] Modules/ directory created
- [x] All 11 module folders created (Assessment & UserManagement removed per sync)
- [x] Phase 1-2: Only Core & Academic modules enabled (others disabled to avoid service errors)
- [x] Each module has standard structure (Config, Database, Http, Resources, Routes, Providers)
-- [x] Repositories/ folders removed (archived)
- [x] Services/ folders limited to Core, Academic, Settings (removed from placeholders)

## Authentication & Authorization

### Role System

- [x] User model has role column
- [x] 4 roles defined: admin, tutor, siswa, pengawas
  - [x] admin
  - [x] tutor
  - [x] siswa
  - [x] pengawas (added via migration)
- [x] User model methods:
  - [x] isAdmin()
  - [x] isTutor()
  - [x] isSiswa()
  - [x] isPengawas()
- [x] `dashboardRouteName()` handles `pengawas` and route `pengawas.dashboard` is registered

### Middleware

- [x] isAdmin middleware created
- [x] isTutor middleware created
- [x] isSiswa middleware created
- [x] IsPengawas middleware created
- [x] Middleware registered in Kernel.php
- [x] Settings module uses `'role.admin'` middleware (fixed Spatie style)

### Login & Redirect

- [x] Login form created
- [x] Authentication logic working
- [x] Role-based redirect implemented for all 4 roles
  - [x] Admin → admin.dashboard
  - [x] Tutor → tutor.dashboard
  - [x] Siswa → siswa.dashboard
  - [x] Pengawas → pengawas.dashboard
- [x] Logout implemented

## Layouts & Navigation

### Role-Based Layouts

- [x] resources/views/layouts/admin.blade.php
- [x] resources/views/layouts/tutor.blade.php
- [x] resources/views/layouts/student.blade.php
- [x] resources/views/layouts/pengawas.blade.php
- [x] resources/views/layouts/guest.blade.php
- [x] resources/views/layouts/master.blade.php (base)

### Sidebars

- [x] resources/views/components/sidebar/admin.blade.php
  - [x] Akademik submenu
  - [x] Website submenu
  - [x] Enrollment submenu
  - [x] Pembelajaran submenu
  - [x] Ujian submenu
  - [x] Data Pengguna submenu
  - [x] Laporan submenu (disabled)
  - [x] Pengaturan submenu
  - [⚠️] Pengawas menu item disabled (should redirect to pengawas panel)

- [x] resources/views/components/sidebar/tutor.blade.php
  - [x] Dashboard
  - [x] Pembelajaran submenu
  - [x] Kelas Saya submenu (disabled)
  - [x] Ujian submenu (disabled)

- [x] resources/views/components/sidebar/student.blade.php
  - [x] Dashboard
  - [x] Pembelajaran submenu
  - [x] Ujian Online submenu
  - [x] Profil item (disabled)

- [x] resources/views/components/sidebar/pengawas.blade.php

### Navbars

- [x] resources/views/components/navbar/admin.blade.php
- [x] resources/views/components/navbar/tutor.blade.php
- [x] resources/views/components/navbar/student.blade.php
- [x] resources/views/components/navbar/pengawas.blade.php

## Reusable Components

### Status

- [x] page-header.blade.php
- [x] empty-state.blade.php created
- [x] placeholder-page.blade.php created
- [x] card.blade.php (duplicate removed)
- [x] badge.blade.php (duplicate removed)
- [x] alert.blade.php (duplicate removed)
- [x] button.blade.php
- [x] form-input.blade.php
- [x] modal.blade.php (Alpine.js)
- [x] breadcrumb.blade.php
- [x] pagination.blade.php
- [x] loading.blade.php

### CTA Design System

- [x] Blueprint defined (verb patterns per role)
- [x] Implemented in page-header (`primaryAction`, `secondaryAction` + `Route::has()` guards)
- [x] Sidebar items show "Coming Soon" for disabled items
- [⚠️] Inconsistent CTA usage across pages
- [x] No href="#" violations found in codebase

### Component Standardization

- [x] All reusable Blade components in resources/views/components/
- [x] Consistent Tailwind CSS usage
- [x] Standardized props and slots
- [x] Duplicate components removed from Modules/Core/
- [x] Badge component created in canonical location

## Database Migrations

### Core Module

- [x] 2024_01_01_000001_create_users_table.php
  - [x] role enum includes pengawas (migration added)
  - [x] Timestamps
  - [x] Soft deletes
  - [x] Indexes on role, status

- [x] 2024_01_01_000022_create_attendance_table.php
- [x] 2024_01_01_000024_create_audit_logs_table.php

### Status

- [⚠️] Core Phase 1-2 migrations exist, but route-level cleanup is still needed for canonical module ownership
- [⚠️] learning_progress table has polymorphic columns (complex design)
- [⚠️] exam_results table uses per-question rows instead of the blueprint's attempt-level design
- [❌] Phase 5 CBT tables incomplete (missing exam_tokens, exam_monitorings, exam_logs)

## Routes Organization

### Public Routes

- [x] / (homepage)
- [x] /login
- [x] /register
- [x] /logout
- [x] /unauthorized

### Admin Routes

- [x] /admin/dashboard (admin.dashboard)
- [x] /admin/website/* (CMS articles, announcements, etc.)
- [⚠️] /admin/pembelajaran/* (LMS placeholder surface; canonical route set still duplicated elsewhere)
- [⚠️] /admin/cbt/* (CBT placeholder surface; tokens/monitoring/logs not wired)
- [⚠️] /admin/academic/* (Academic route tree exists, but legacy and module routes are both active)
- [⚠️] /admin/settings/* (Settings surface exists, but naming and scope differ from the blueprint)

### Tutor Routes

- [x] /tutor/dashboard (tutor.dashboard)
- [⚠️] /tutor/lms/* (commented-out scaffold; not active)

### Siswa Routes

- [x] /siswa/dashboard (siswa.dashboard)
- [⚠️] /siswa/lms/* (commented-out scaffold; not active)
- [x] Legacy /lms/* siswa routes (`lms.student.*`) removed; consolidated to `siswa.lms.*`

### Pengawas Routes

- [x] /pengawas/dashboard registered (`pengawas.dashboard`)
- [⚠️] Remaining pengawas routes (jadwal monitoring/log) are still placeholder-only and not operational

### Scaffolding Routes (Should NOT exist)

- [x] Scaffold route registrations removed from module providers (archived)

---

# PHASE 2 — ACADEMIC MANAGEMENT

## Tahun Ajaran (Academic Year)

- [x] Migration created (2024_01_01_000002_create_tahun_ajarans_table.php)
- [x] Model created (TahunAjaran)
- [x] Controller created (AcademicYearController)
  - [x] index() - list all academic years
  - [x] create() - show create form
  - [x] store() - save new academic year
  - [x] show() - show details
  - [x] edit() - show edit form
  - [x] update() - save changes
  - [x] destroy() - delete academic year
  - [x] activate() - set as active
  - [x] archive() - archive academic year
- [x] FormRequest created (AcademicYearRequest)
- [x] Service created (AcademicYearService)
- [x] Views created
  - [x] index.blade.php
  - [x] create.blade.php
  - [x] edit.blade.php
  - [x] show.blade.php
- [x] Routes registered
  - [x] admin.academic.tahun-ajaran.index
  - [x] admin.academic.tahun-ajaran.create
  - [x] admin.academic.tahun-ajaran.store
  - [x] admin.academic.tahun-ajaran.show
  - [x] admin.academic.tahun-ajaran.edit
  - [x] admin.academic.tahun-ajaran.update
  - [x] admin.academic.tahun-ajaran.destroy
  - [x] admin.academic.tahun-ajaran.activate
  - [x] admin.academic.tahun-ajaran.archive

## Semester

- [x] Migration created
- [x] Model created
- [x] Controller implemented
- [x] Views implemented (index, create, edit, show)
- [x] CRUD IMPLEMENTED

## Paket

- [x] Migration created
- [x] Model created
- [x] Controller implemented
- [x] Views implemented (index, create, edit, show)
- [x] CRUD IMPLEMENTED

## Kelas

- [x] Migration created (renamed classrooms → kelas)
- [x] Model created (Kelas)
- [x] Controller implemented
- [x] Views implemented
- [x] CRUD IMPLEMENTED

## Mata Pelajaran

- [x] Migration created (subjects table)
- [x] Model created (Subject)
- [ ] Controller (placeholder view only)
- [ ] Views (placeholder only)
- [ ] CRUD NOT IMPLEMENTED

## Jadwal

- [x] Migration created (schedules table)
- [x] Model created
- [ ] Controller (placeholder view only)
- [ ] Views (placeholder only)
- [ ] CRUD NOT IMPLEMENTED

## Kalender Akademik

- [x] Migration created (academic_calendars table)
- [ ] Controller (placeholder view only)
- [ ] Views (placeholder only)
- [ ] CRUD NOT IMPLEMENTED

## Media Library

- [ ] Migration created (media_library table)
- [ ] Model created
- [ ] Controller created
- [ ] Views created
- [ ] CRUD NOT IMPLEMENTED

---

# PHASE 3 — ENROLLMENT & CMS

## Enrollment System

- [x] Migration created (enrollments table)
- [x] Model created (Enrollment)
- [⚠️] Routes registered as placeholder-only in legacy route file
- [ ] Controller NOT IMPLEMENTED
- [ ] Views NOT CREATED

## CMS — Articles/Posts

- [x] Migration created (posts table)
- [x] Model created (Post)
- [x] Controller created (PostController)
  - [x] index()
  - [x] create()
  - [x] store()
  - [x] edit()
  - [x] update()
  - [x] destroy()
- [x] Views created
  - [x] index.blade.php
  - [x] create.blade.php
  - [x] edit.blade.php
  - [x] public show.blade.php
- [x] Routes registered (admin.website.articles.*)

## CMS — Announcements

- [x] Migration created
- [x] Model created
- [x] Controller created (AnnouncementController)
- [x] Views created
- [x] Routes registered (admin.website.announcements.*)

## CMS — Categories

- [x] Migration created
- [x] Model created
- [x] Controller created
- [x] Routes registered

## CMS — Pages

- [x] Migration created
- [x] Model created
- [x] Controller created
- [x] Views created (placeholder)

## CMS — Banners

- [x] Migration created
- [x] Model created
- [x] Controller created
- [x] Views created (placeholder)

## CMS — Gallery

- [x] Migration created
- [x] Model created
- [x] Controller created
- [x] Views created (placeholder)

---

# PHASE 4 — LMS (LEARNING MANAGEMENT SYSTEM)

## Modules

- [x] Migration created (modules table)
- [x] Model created (LearningModule)
- [x] Controller created (LmsModuleController)
  - [x] index()
  - [x] create()
  - [x] store()
  - [x] edit()
  - [x] update()
  - [x] destroy()
- [x] Views created
  - [x] index.blade.php
  - [x] create.blade.php
  - [x] edit.blade.php
- [x] Routes registered (admin.pembelajaran.modules.*)

## Materials

- [x] Migration created
- [x] Model created
- [x] Controller created (MaterialController)
- [ ] Views created (minimal)
- [x] Routes registered

## Videos

- [x] Migration created
- [x] Model created
- [ ] Controller (NOT implemented)
- [ ] Views (NOT created)

## Assignments

- [x] Migration created
- [x] Model created
- [x] Controller created (AssignmentController)
  - [x] submit() - student submission
- [⚠️] Admin assignment management (partial in LmsModuleController)
- [x] Routes registered

## Assignment Submissions

- [x] Migration created
- [x] Model created
- [x] Submission logic in AssignmentController

## Quizzes

- [x] Migration created
- [x] Model created
- [x] Controller created (QuizController)
  - [x] submit() - quiz submission + auto-grading
- [x] Routes registered

## Quiz Attempts

- [x] Migration created
- [x] Model created
- [x] Logic in QuizController

## Reflections

- [x] Migration created
- [x] Model created
- [ ] Controller (NOT implemented)
- [ ] Views (NOT created)

## Learning Progress

- [x] Migration created (with polymorphic design)
- [x] Model created
- [x] Service layer (LearningService)
- [x] Progress tracking logic

## Learning Flow

- [x] Sequential flow enforced via database design
- [x] Progress percentage tracking
- [x] Status tracking (not_started, in_progress, completed, failed)
- [⚠️] Tutor using StudentController (bad UX separation)

---

# PHASE 5 — CBT (COMPUTER BASED TEST)

## Exams

- [x] Migration created
- [x] Model created (Exam)
- [⚠️] Controller created (ExamController - placeholder only)
- [ ] Views (NOT created)
- [x] Routes created (minimal)

## Questions

- [x] Migration created
- [x] Model created
- [⚠️] Schema differs from blueprint (exam_results per question, not exam_attempts)
- [ ] Question bank management (NOT implemented)

## Question Banks

- [x] Migration created (question_banks table)
- [x] Model created
- [⚠️] Controller created (QuestionBankController - placeholder only)
- [ ] Views (NOT created)

## Question Options

- [x] Migration created
- [x] Model created

## Exam Sessions

- [ ] Not part of the blueprint's canonical CBT flow

## Exam Results

- [x] Migration created (exam_results table)
- [x] Model created
- [⚠️] Schema design: per-question results instead of per-attempt
- [ ] Grading logic (NOT fully implemented)

## Exam Tokens

- [❌] Migration NOT created
- [❌] Model NOT created
- [❌] Routes NOT created
- [❌] BLOCKED: Required for CBT security

Recommended: create migration `create_exam_tokens_table.php` with columns:
  - `id`, `exam_id`, `token`, `expires_at`, `issued_by`, `max_uses`, `uses_count`, `metadata`, timestamps
  - Artisan: `php artisan make:migration create_exam_tokens_table --create=exam_tokens`

## Exam Monitoring

- [❌] Migration NOT created
- [❌] Model NOT created
- [❌] Routes NOT created
- [❌] BLOCKED: Required for pengawas role

Recommended: create migration `create_exam_monitorings_table.php` with columns:
  - `id`, `exam_id`, `exam_session_id`, `monitor_id` (pengawas), `event_type`, `payload` (json), `recorded_at`, timestamps
  - Artisan: `php artisan make:migration create_exam_monitorings_table --create=exam_monitorings`

## Exam Logs (Anti-Cheat)

- [❌] Migration NOT created
- [❌] Routes NOT created
- [❌] BLOCKED: Required for exam integrity

Recommended: create migration `create_exam_logs_table.php` with columns:
  - `id`, `exam_attempt_id` or `exam_session_id`, `user_id`, `event`, `ip_address`, `user_agent`, `metadata` (json), `created_at`
  - Artisan: `php artisan make:migration create_exam_logs_table --create=exam_logs`

Suggested schema change (align with `MASTER_BLUEPRINT.md`):
- Add `exam_attempts` table (one row per attempt) and `exam_answers` (per-question answers linked to attempt). This simplifies grading and monitoring versus current per-question `exam_results`.
- Artisan commands:
  - `php artisan make:migration create_exam_attempts_table --create=exam_attempts`
  - `php artisan make:migration create_exam_answers_table --create=exam_answers`


---

# PHASE 6 — REPORTING & ANALYTICS

## Student Reports

- [⚠️] Migration created (reports table, not blueprint-named student_reports)
- [ ] Controller (placeholder only)
- [ ] Views (NOT created)
- [ ] CRUD NOT IMPLEMENTED

## Activity Logs

- [⚠️] Migration created (audit_logs table, not blueprint-named activity_logs)
- [ ] Views (NOT created)

## Analytics Dashboard

- [ ] NOT STARTED

---

# PHASE 7 — NOTIFICATION SYSTEM

## Email Notifications

- [ ] NOT STARTED

## WhatsApp Integration

- [ ] NOT STARTED

## In-App Notifications

- [⚠️] Migration created
- [ ] Logic (NOT implemented)

## Push Notifications (PWA)

- [ ] NOT STARTED

---

# PHASE 8 — API & MOBILE

## REST API

- [⚠️] routes/api.php exists (minimal)
- [x] Api controller for Academic (AcademicYearApiController)
- [ ] Full API layer (NOT started)

## PWA Support

- [ ] NOT STARTED

## Mobile Wrapper

- [ ] NOT STARTED

---

# OVERALL COMPLETION RATE

| Phase | Target | Actual | % | Status |
|-------|--------|--------|---|--------|
| 1 | Foundation | 85% | 85% | ⚠️ Needs cleanup |
| 2 | Academic | 30% | 55% | ⚠️ Core CRUD exists, route cleanup needed |
| 3 | Enrollment & CMS | 15% | 50% | ⚠️ CMS good, Enrollment inactive |
| 4 | LMS | 40% | 45% | ⚠️ Core logic there, route duplication |
| 5 | CBT | 15% | 15% | ❌ Controllers placeholder |
| 6 | Reporting | 5% | 10% | ⚠️ Naming drift with blueprint |
| 7 | Notification | 0% | 5% | ⚠️ Table exists, logic missing |
| 8+ | Advanced | 0% | 0% | ❌ Not started |
| **TOTAL** | **~30%** | **~37%** | **37%** | **⚠️ MODERATE** |

---

# BLOCKERS TO CLEAR

### Before Phase 2 Completion

1. [❌] Remove legacy academic route duplication and make module routes canonical
2. [❌] Normalize `classrooms`/`kelas` references across dependent modules
3. [⚠️] Replace remaining placeholder academic screens for Mapel, Jadwal, and Kalender Akademik
4. [⚠️] Finish component rollout on all active phase pages

### Before Phase 3 Completion

5. [⚠️] Activate Enrollment with a real controller-backed workflow
6. [❌] Add Media module scaffold and media_library table
7. [⚠️] Standardize CMS and enrollment placeholder pages with shared components

### Before Phase 4 Completion

8. [❌] Separate tutor and student LMS controller surfaces
9. [⚠️] Review learning progress schema for non-polymorphic alignment

### Before Phase 5 Completion

10. [❌] Add CBT token system and align attempt schema
11. [❌] Add exam monitoring tables + routes for pengawas
12. [⚠️] Replace pengawas placeholder dashboard with real monitoring flow

### Before Phase 6 Completion

13. [⚠️] Align reporting table names with blueprint naming
14. [⚠️] Align settings table naming with blueprint naming

---

# COMPONENT USAGE TRACKER

| Component | Created | Used | Usage % | Status |
|-----------|---------|------|---------|--------|
| page-header | ✅ | ✅ | 15% | 🟡 CREATED, PARTIAL ROLLOUT |
| empty-state | ✅ | ✅ | 15% | 🟡 CREATED |
| placeholder-page | ✅ | ✅ | 10% | 🟡 CREATED |
| card | ✅ | ⚠️ | 30% | 🟡 PARTIAL |
| alert | ✅ | ✅ | 70% | 🟢 GOOD |
| badge | ✅ | ⚠️ | 20% | 🟡 PARTIAL |
| button | ✅ | ✅ | 80% | 🟢 GOOD |
| modal | ✅ | ⚠️ | 40% | 🟡 PARTIAL |
| pagination | ✅ | ✅ | 60% | 🟢 GOOD |
| breadcrumb | ✅ | ✅ | 50% | 🟢 GOOD |

---

# ACTION ITEMS

## Updates Applied (13 May 2026)

- **Scaffolding created:**
  - `Modules/License` (module.json, provider, migration, entity)
  - `Modules/Subscription` (module.json, provider, plans migration, entity)
  - `Modules/Billing` (module.json, provider, invoices migration, entity)
  - CBT migrations added: `exam_tokens`, `exam_monitorings`, `exam_logs`, `exam_attempts`, `exam_answers`

- **Quick next steps:**
  - Register new module providers or enable modules via `modules_statuses.json`.
  - Run migrations: `php artisan migrate` (review DB backup first).
  - Implement `License` validation service and wire plan gating in `Modules/Core`.

- **License service:** `LicenseValidator` service and `license.valid` middleware alias scaffolded and registered in `Modules/Core` (basic behavior: key lookup, active status, 7-day grace). Middleware aborts `403` when license invalid.

## Immediate (Next Sprint)

- [❌] Consolidate Academic routes into one canonical module surface
- [❌] Normalize `classrooms`/`kelas` foreign keys and dependent relations
- [❌] Create CBT exam token, monitoring, and log tables
- [❌] Add Media module scaffold and `media_library` migration
- [⚠️] Replace remaining placeholder pages with shared components and valid next-step CTAs
- [⚠️] Finish rollback-safe cleanup for legacy route files and placeholders
- [x] Fix Spatie dependency conflict (removed, custom role logic in use)

## Phase 2 (2-3 weeks)

- [x] Semester CRUD is already implemented
- [x] Paket CRUD is already implemented
- [x] Kelas CRUD is already implemented
- [ ] Implement Mata Pelajaran CRUD
- [ ] Implement Jadwal CRUD
- [⚠️] Activate Enrollment routes with real controller logic
- [⚠️] Limit Services/ to shared logic

## Phase 3+ (As scheduled)

- [⚠️] Complete CMS Features
- [❌] Refactor LMS student/tutor separation
- [❌] Implement CBT token system
- [❌] Implement pengawas monitoring
- [⚠️] Build reporting dashboards

---

**Last Reviewed:** May 13, 2026  
**Next Review:** After Critical Issues fix sprint
