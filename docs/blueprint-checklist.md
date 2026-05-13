# PKBM THI Platform — Blueprint Implementation Checklist

**Last Updated:** May 13, 2026  
**Current Phase:** 1 → 2  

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
- [x] All 13 module folders created:
  - [x] Website/
  - [x] CMS/
  - [x] Core/
  - [x] Academic/
  - [x] Enrollment/
  - [x] LMS/
  - [x] CBT/
  - [x] Reporting/
  - [x] Media/
  - [x] Notification/
  - [x] Settings/
  - [⚠️] UserManagement/ (uses Spatie, not installed)
  - [⚠️] Assessment/ (redundant with Reporting)
- [x] Each module has standard structure (Config, Database, Http, Resources, Routes, Providers)
- [⚠️] Repositories/ folders present (violates blueprint)
- [⚠️] Services/ folders in multiple modules (should be limited)

## Authentication & Authorization

### Role System

- [x] User model has role column
- [x] 4 roles defined: admin, tutor, siswa, ??? (missing pengawas)
  - [x] admin
  - [x] tutor
  - [x] siswa
  - [❌] pengawas (MISSING from enum)
- [x] User model methods:
  - [x] isAdmin()
  - [x] isTutor()
  - [x] isSiswa()
  - [❌] isPengawas() (NOT CREATED)
- [x] dashboardRouteName() method
  - [x] Returns admin.dashboard for admin
  - [x] Returns tutor.dashboard for tutor
  - [x] Returns siswa.dashboard for siswa
  - [❌] Returns siswa.dashboard for pengawas (WRONG!)

### Middleware

- [x] isAdmin middleware created
- [x] isTutor middleware created
- [x] isSiswa middleware created
- [❌] IsPengawas middleware MISSING
- [x] Middleware registered in Kernel.php
- [⚠️] Settings module uses `'role:admin'` (Spatie style) instead of `isAdmin`

### Login & Redirect

- [x] Login form created
- [x] Authentication logic working
- [x] Role-based redirect implemented
  - [x] Admin → admin.dashboard
  - [x] Tutor → tutor.dashboard
  - [x] Siswa → siswa.dashboard
  - [❌] Pengawas → ??? (will fail)
- [x] Logout implemented

## Layouts & Navigation

### Role-Based Layouts

- [x] resources/views/layouts/admin.blade.php
- [x] resources/views/layouts/tutor.blade.php
- [x] resources/views/layouts/student.blade.php
- [❌] resources/views/layouts/pengawas.blade.php (MISSING)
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

- [❌] resources/views/components/sidebar/pengawas.blade.php (MISSING)

### Navbars

- [x] resources/views/components/navbar/admin.blade.php
- [x] resources/views/components/navbar/tutor.blade.php
- [x] resources/views/components/navbar/student.blade.php
- [❌] resources/views/components/navbar/pengawas.blade.php (MISSING)

## Reusable Components

### Status

- [x] page-header.blade.php created
  - [x] Accepts title, description props
  - [⚠️] NOT USED in any views (0 usages found)
- [❌] empty-state.blade.php NOT CREATED
- [❌] placeholder-page.blade.php NOT CREATED
- [x] card.blade.php (duplicate in resources/ and Core/)
- [x] badge.blade.php (duplicate in resources/ and Core/)
- [x] alert.blade.php (duplicate in resources/ and Core/)
- [x] button.blade.php
- [x] form-input.blade.php
- [x] modal.blade.php (Alpine.js)
- [x] breadcrumb.blade.php
- [x] pagination.blade.php
- [x] loading.blade.php

### CTA Design System

- [x] Blueprint defined (verb patterns per role)
- [⚠️] NOT IMPLEMENTED in page-header (no primary-action, secondary-action props)
- [x] Sidebar items show "Coming Soon" for disabled items
- [⚠️] Inconsistent CTA usage across pages
- [⚠️] Some links use href="#" (violates blueprint rule)

## Database Migrations

### Core Module

- [x] 2024_01_01_000001_create_users_table.php
  - [x] role enum with 3 values (missing pengawas)
  - [x] Timestamps
  - [x] Soft deletes
  - [x] Indexes on role, status

- [x] 2024_01_01_000022_create_attendance_table.php
- [x] 2024_01_01_000024_create_audit_logs_table.php

### Status

- [x] All Phase 1-2 migrations created
- [⚠️] learning_progress table has polymorphic columns (complex design)
- [⚠️] exam_results table per-question design (differs from blueprint exam_attempts)
- [ ] Phase 5 CBT tables incomplete (missing exam_tokens, exam_monitoring, exam_logs)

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
- [⚠️] /admin/pembelajaran/* (LMS)
- [⚠️] /admin/cbt/* (CBT)
- [⚠️] /admin/academic/* (Academic - routes in place but some views placeholder)
- [⚠️] /admin/settings/* (Settings)

### Tutor Routes

- [x] /tutor/dashboard (tutor.dashboard)
- [x] /tutor/lms/* (LMS)

### Siswa Routes

- [x] /siswa/dashboard (siswa.dashboard)
- [x] /siswa/lms/* (LMS)

### Pengawas Routes

- [❌] /pengawas/* COMPLETELY MISSING

### Scaffolding Routes (Should NOT exist)

- [⚠️] /admin/scaffold/lms/* (28 routes)
- [⚠️] /admin/scaffold/cbt/* (24 routes)
- [⚠️] /admin/scaffold/academic/* (?)
- [⚠️] /admin/scaffold/settings/* (36 routes)
- [⚠️] /admin/scaffold/users/* (?)
- [⚠️] /admin/scaffold/cms/* (28 routes)
- [⚠️] /admin/scaffold/reporting/* (?)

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
- [x] Routes placeholder
- [ ] Controller (placeholder view only)
- [ ] Views (placeholder only)
- [ ] CRUD NOT IMPLEMENTED

## Paket

- [x] Migration created
- [x] Model created
- [ ] Controller (placeholder view only)
- [ ] Views (placeholder only)
- [ ] CRUD NOT IMPLEMENTED

## Kelas

- [x] Migration created (renamed classrooms → kelas)
- [x] Model created (Kelas)
- [ ] Controller (placeholder view only)
- [ ] Views (placeholder only)
- [ ] CRUD NOT IMPLEMENTED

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

---

# PHASE 3 — ENROLLMENT & CMS

## Enrollment System

- [x] Migration created (enrollments table)
- [x] Model created (Enrollment)
- [ ] Routes NOT ACTIVATED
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
- [⚠️] Schema differs from blueprint (exam_results per question, not question_id in exam_attempts)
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

- [x] Migration created (exam_sessions table)
- [x] Model created
- [⚠️] Controller created (ExamSessionController - placeholder only)

## Exam Results

- [x] Migration created (exam_results table)
- [x] Model created
- ⚠️ Schema design: per-question results instead of per-attempt
- [ ] Grading logic (NOT fully implemented)

## Exam Tokens

- [❌] Migration NOT created
- [❌] Model NOT created
- [❌] Routes NOT created
- [❌] BLOCKED: Required for CBT security

## Exam Monitoring

- [❌] Migration NOT created
- [❌] Model NOT created
- [❌] Routes NOT created
- [❌] BLOCKED: Required for pengawas role

## Exam Logs (Anti-Cheat)

- [❌] Migration NOT created
- [❌] Routes NOT created
- [❌] BLOCKED: Required for exam integrity

---

# PHASE 6 — REPORTING & ANALYTICS

## Student Reports

- [x] Migration created (reports table)
- [ ] Controller (placeholder only)
- [ ] Views (NOT created)
- [ ] CRUD NOT IMPLEMENTED

## Activity Logs

- [x] Migration created (audit_logs table)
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

- [x] Migration created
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
| 2 | Academic | 30% | 25% | ⚠️ Tahun Ajaran done, rest pending |
| 3 | Enrollment & CMS | 15% | 60% | ⚠️ CMS good, Enrollment inactive |
| 4 | LMS | 40% | 50% | ⚠️ Core logic there, route duplication |
| 5 | CBT | 15% | 20% | ❌ Controllers placeholder |
| 6 | Reporting | 5% | 5% | ❌ Minimal |
| 7 | Notification | 0% | 0% | ❌ Not started |
| 8+ | Advanced | 0% | 0% | ❌ Not started |
| **TOTAL** | **~30%** | **~31%** | **31%** | **⚠️ MODERATE** |

---

# BLOCKERS TO CLEAR

### Before Phase 2 Completion

1. [❌] Pengawas role implementation (CRITICAL)
2. [❌] LMS route duplication (CRITICAL)
3. [❌] empty-state component creation (HIGH)
4. [❌] page-header component integration (HIGH)

### Before Phase 3 Completion

5. [❌] Enrollment routes activation (HIGH)
6. [❌] placeholder-page component creation (MEDIUM)
7. [❌] Scaffold routes removal (MEDIUM)

### Before Phase 4 Completion

8. [❌] Tutor/Student controller separation (HIGH)
9. [❌] Learning progress schema optimization (MEDIUM)

### Before Phase 5 Completion

10. [❌] CBT schema alignment (exam_tokens, exam_attempts)
11. [❌] Exam monitoring table + routes (HIGH)
12. [❌] Pengawas monitoring dashboard (HIGH)

---

# COMPONENT USAGE TRACKER

| Component | Created | Used | Usage % | Status |
|-----------|---------|------|---------|--------|
| page-header | ✅ | ❌ | 0% | 🔴 UNUSED |
| empty-state | ❌ | N/A | 0% | 🔴 MISSING |
| placeholder-page | ❌ | N/A | 0% | 🔴 MISSING |
| card | ✅ | ⚠️ | 30% | 🟡 PARTIAL |
| alert | ✅ | ✅ | 70% | 🟢 GOOD |
| badge | ✅ | ⚠️ | 20% | 🟡 PARTIAL |
| button | ✅ | ✅ | 80% | 🟢 GOOD |
| modal | ✅ | ⚠️ | 40% | 🟡 PARTIAL |
| pagination | ✅ | ✅ | 60% | 🟢 GOOD |
| breadcrumb | ✅ | ✅ | 50% | 🟢 GOOD |

---

# ACTION ITEMS

## Immediate (Next Sprint)

- [ ] Add 'pengawas' to User.role enum
- [ ] Create IsPengawas middleware
- [ ] Create pengawas.dashboard route
- [ ] Create pengawas layout + sidebar + navbar
- [ ] Update login redirect for pengawas
- [ ] Create empty-state.blade.php component
- [ ] Create placeholder-page.blade.php component
- [ ] Consolidate LMS route duplication (remove lms.student.* or sisza.lms.*)
- [ ] Fix Spatie dependency conflict (install or remove)

## Phase 2 (2-3 weeks)

- [ ] Implement Semester CRUD
- [ ] Implement Paket CRUD
- [ ] Implement Kelas CRUD
- [ ] Implement Mata Pelajaran CRUD
- [ ] Implement Jadwal CRUD
- [ ] Activate Enrollment routes
- [ ] Remove Repositories/ folders
- [ ] Limit Services/ to shared logic
- [ ] Remove 150+ admin/scaffold/* routes

## Phase 3+ (As scheduled)

- [ ] Complete CMS Features
- [ ] Refactor LMS student/tutor separation
- [ ] Implement CBT token system
- [ ] Implement pengawas monitoring
- [ ] Build reporting dashboards

---

**Last Reviewed:** May 13, 2026  
**Next Review:** After Critical Issues fix sprint
