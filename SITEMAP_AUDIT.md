# 📋 SITEMAP AUDIT - PKBM THI System (2026-05-11)

## Dokumen Struktur Halaman Saat Ini (AUDIT)

---

# 🔴 SITEMAP LAMA - CURRENT STATE (As-Is)

## I. PUBLIC WEBSITE (No Auth Required)

### A. Landing & Info Pages
- `/` → Website Home (CMS Module)
- `/program` → Program Info
- `/articles` → Articles List
- `/articles/{slug}` → Article Detail
- `/announcements` → Announcements List
- `/announcements/{id}` → Announcement Detail
- `/gallery` → Gallery
- `/about` → About
- `/contact` → Contact

### B. Authentication Routes
- `/login` → Login Form
- `/register` → Register Form
- `/logout` → Logout (POST)
- `/unauthorized` → 403 Error

---

## II. ADMIN PANEL

### A. Admin Dashboard
- `/admin/dashboard` → Dashboard (Core Module)
  - Stats: Total Siswa, Tutor, Kelas, Modul, Ujian, Artikel
  - Quick Actions
  - Recent Activities

### B. Settings Section (`/admin/settings/*`)
- `/admin/settings/identity` → Profil Sekolah
- `/admin/settings/roles` → Manajemen Role
- `/admin/settings/branding` → Branding
- `/admin/settings/theme` → Theme
- `/admin/settings/login` → Login Settings
- `/admin/settings/website` → Website Settings
- `/admin/settings/email` → Email Settings
- `/admin/settings/whatsapp` → WhatsApp Settings
- `/admin/settings/backup` → Backup & Restore
- `/admin/settings/maintenance` → Maintenance
- `/admin/settings/system` → System Info

### C. User Management (`/admin/users/*`)
- `/admin/users/` → All Users
- `/admin/users/{user}/edit` → Edit User
- `/admin/users/admin/` → Admin Users (backward compat)
- `/admin/users/tutors` → List Tutors
- `/admin/users/students` → List Students
- POST/PUT/DELETE operations

### D. Website/CMS (`/admin/website/*`)
- `/admin/website/` → CMS Dashboard
- `/admin/website/articles/*` → Article CRUD
  - `/index`, `/create`, `/{post}/edit`
- `/admin/website/announcements/*` → Announcement CRUD
- `/admin/website/categories/*` → Category CRUD
- `/admin/website/pages/*` → Pages CRUD
- `/admin/website/gallery/*` → Gallery CRUD
- `/admin/website/banners/*` → Banners CRUD
- `/admin/website/settings` → Website Display Settings

### E. Academic Management (`/admin/academic/*`)
- `/admin/academic/` → Academic Index (redirects to tahun-ajaran)
- `/admin/academic/tahun-ajaran*` → Academic Year CRUD ✅ IMPLEMENTED
  - `/index`, `/create`, `/{id}/edit`, `/{id}` (show), CRUD operations
  - Actions: activate, archive, destroy
- `/admin/academic/semester` → Semester List (placeholder)
- `/admin/academic/paket` → Paket List (placeholder)
- `/admin/academic/kelas` → Classroom List (placeholder)
- `/admin/academic/mata-pelajaran` → Subject List (placeholder)
- `/admin/academic/jadwal` → Schedule List (placeholder)
- `/admin/academic/kalender-akademik` → Academic Calendar (placeholder)

### F. Enrollment (`/admin/enrollment/*`) 
- `/admin/enrollment/students` → Student Enrollment (placeholder)
- `/admin/enrollment/tutors` → Tutor Assignment (placeholder)

### G. Learning Management (`/admin/pembelajaran/*`)
- `/admin/pembelajaran/` → LMS Index (redirects to modules)
- `/admin/pembelajaran/modules/*` → Module CRUD ✅
  - `/index`, `/create`, `/{id}/edit`, CRUD operations
- `/admin/pembelajaran/materials/*` → Material CRUD ✅
- `/admin/pembelajaran/assignments/*` → Assignment CRUD ✅
  - `/{id}/submissions`, `/submissions/{submission}/grade`
- `/admin/pembelajaran/quizzes` → Quiz Management (placeholder)
- `/admin/pembelajaran/progress` → Progress Tracking (placeholder)
- `/admin/pembelajaran/grades` → Grade Management (placeholder)
- `/admin/pembelajaran/certificates` → Certificate Management (placeholder)

### H. Exam/CBT (`/admin/cbt/*`)
- `/admin/cbt/exams` → Exam List (placeholder)
- `/admin/cbt/question-banks` → Question Banks (placeholder)
- `/admin/cbt/tokens` → Exam Tokens (placeholder)
- `/admin/cbt/results` → Exam Results (placeholder)
- `/admin/cbt/settings` → CBT Settings (placeholder)

### I. Admin Shortcuts
- `/admin/lms/*` → Redirects to `/admin/pembelajaran/*`

---

## III. TUTOR PANEL

### A. Tutor Dashboard
- `/tutor/dashboard` → Dashboard (Core Module)
  - Stats: Created Modules, Grading Tasks, Progress Records
  - Assigned Classes
  - Assigned Subjects
  - Recent Modules
  - Teaching Schedule

### B. Learning Management (`/tutor/lms/*`)
- `/tutor/lms/` → LMS Dashboard (redirects)
- `/tutor/lms/dashboard` → Dashboard
- `/tutor/lms/modules` → Module List
- `/tutor/lms/materials` → Material List (placeholder)
- `/tutor/lms/assignments` → Assignment List ✅
- `/tutor/lms/assignments/{id}/submissions` → Submissions
- `/tutor/lms/assignments/submissions/{submission}/grade` → Grade Submission
- `/tutor/lms/quizzes` → Quiz Management (placeholder)
- `/tutor/lms/progress` → Progress Tracking (placeholder)
- `/tutor/lms/grades` → Grade Management (placeholder)
- `/tutor/lms/certificates` → Certificate Management (placeholder)

### C. Sidebar Menu Items
```
Dashboard
├── Kelas Saya
│   ├── Daftar Kelas [❌ disabled]
│   └── Jadwal Mengajar [❌ disabled]
├── Materi Pembelajaran
│   ├── Modul [✅]
│   ├── Tugas [✅]
│   ├── Quiz [✅]
│   └── Progress [✅]
├── Ujian
│   ├── Bank Soal [❌ disabled]
│   ├── Jadwal Ujian [❌ disabled]
│   └── Hasil Ujian [❌ disabled]
```

---

## IV. SISWA/STUDENT PANEL

### A. Student Dashboard
- `/siswa/dashboard` → Dashboard (Core Module - uses LMS view)
  - Stats: Progress, Modules Done, Upcoming Exams, Certificates (all "Sedang Dikembangkan")
  - Current Learning (placeholder)
  - Learning Progress (placeholder)
  - Announcements (placeholder)

### B. Learning Management (`/siswa/lms/*`)
- `/siswa/lms/` → LMS Dashboard (redirects to `lms.student.dashboard`)
- `/lms/dashboard` → Student Dashboard ✅
- `/lms/modules` → Module List ✅
- `/lms/materials` → Material List (placeholder)
- `/lms/assignments` → Assignment List (placeholder)
- `/lms/quizzes` → Quiz List (placeholder)
- `/lms/progress` → Progress Tracking (placeholder)
- `/lms/grades` → Grade Tracking (placeholder)
- `/lms/certificates` → Certificate List (placeholder)
- `/lms/modules/{id}` → Module Detail ✅
- `/lms/modules/{id}/complete` → Mark Module Complete ✅
- `/lms/assignments/{id}/submit` → Submit Assignment (placeholder)
- `/lms/quizzes/{id}/submit` → Submit Quiz (placeholder)

### C. Sidebar Menu Items
```
Dashboard
├── Modul Pembelajaran [✅]
├── Tugas [✅]
├── Quiz [✅]
├── Ujian Online [❌ disabled]
├── Progress Belajar [❌ disabled]
├── Nilai & Sertifikat [❌ disabled]
└── Profil [❌ disabled]
```

---

## V. API Routes (`/api/*`)
- `/api/academic-years` → Get all academic years
- `/api/academic-years/active` → Get active academic year
- `/api/academic-years/{id}` → Get specific year

---

# 🟡 PROBLEMS IDENTIFIED

## A. Dead-End Menu Items (Disabled but Route Exists)

### Siswa Panel Issues
```
❌ Ujian Online - route exists at /siswa/lms/exams (disabled in menu)
❌ Progress Belajar - route exists at /siswa/lms/progress (disabled)
❌ Nilai & Sertifikat - route exists at /siswa/lms/grades (disabled)
❌ Profil - no route implemented
```

### Tutor Panel Issues
```
❌ Daftar Kelas - no route
❌ Jadwal Mengajar - no route
❌ Bank Soal - no route
❌ Jadwal Ujian - no route
❌ Hasil Ujian - no route
```

## B. Orphaned Routes (Routes without Menu Items)

### Admin Section
- `/admin/cms/posts` - exists but not in sidebar
- `/admin/cms/announcements` - exists but not in sidebar
- All `/admin/lms/*` placeholder routes

### Tutor Section
- `/tutor/lms/materials` - placeholder view exists
- Sidebar shows only primary items, sub-routes are secondary

## C. Inconsistent Naming Conventions

| Route Prefix | Status |
|--|--|
| `/admin/pembelajaran/` | Main prefix ✅ |
| `/admin/lms/` | Shortcut (redirects) ⚠️ |
| `/admin/cms/` | Alternative naming ⚠️ |
| `/admin/website/` | Alternative naming ⚠️ |
| `/siswa/lms/` | Route exists but dashboard uses different prefix `/lms/` ⚠️ |
| `/tutor/lms/` | Consistent ✅ |

## D. Route Prefix Duplication

```
❌ Both `/admin/pembelajaran/*` and `/admin/cms/` exist
❌ Both `/admin/website/*` and `/admin/cms/` exist
❌ Siswa: `/siswa/lms/` redirects but actual routes are at `/lms/`
```

## E. Placeholder Views Everywhere

**Active Implementations:** ~40 routes
**Placeholder Views:** ~60 routes (showing "Sedang Dikembangkan")

---

# 🟠 STRUCTURAL ISSUES

## 1. Naming Inconsistency
- Admin LMS section: 3 different prefixes (`/admin/pembelajaran/`, `/admin/lms/`, `/admin/cms/`)
- Creates confusion during navigation
- Updates must happen in multiple places

## 2. Menu vs Route Mismatch
- 15+ menu items disabled but routes exist
- 8+ routes exist but have no menu item
- User sees dead-end → confuses workflow

## 3. Role-Based Routing Chaos
- Siswa: `/siswa/lms/dashboard` vs `/lms/dashboard` (both work, inconsistent)
- Some routes use role prefix, some don't

## 4. Placeholder Overload
- Too many "Sedang Dikembangkan" placeholders
- Dilutes UX, creates dead-end feeling
- Should hide placeholders or provide alt flow

## 5. No URL Structure Standard
- Some modules use `/admin/module/*`
- Some use `/admin/section/module/*`
- No clear hierarchy

---

# 📊 ROUTE STATISTICS

| Section | Total Routes | Implemented | Placeholder | Status |
|---------|--|--|--|--|
| Public Website | 9 | 9 | 0 | ✅ Complete |
| Admin Dashboard | 1 | 1 | 0 | ✅ |
| Admin Settings | 11 | 11 | 0 | ✅ |
| Admin Users | 8 | 8 | 0 | ✅ |
| Admin Website/CMS | 15 | 15 | 0 | ✅ |
| Admin Academic | 7 | 1 | 6 | 🟡 Phase 2 |
| Admin Enrollment | 2 | 0 | 2 | 🟡 Phase 3 |
| Admin LMS | 15 | 4 | 11 | 🟡 Phase 4 |
| Admin CBT | 5 | 0 | 5 | 🟡 Phase 5 |
| Tutor Panel | 11 | 3 | 8 | 🟡 Phase 4+ |
| Siswa Panel | 13 | 2 | 11 | 🟡 Phase 4+ |
| API | 3 | 3 | 0 | ✅ |
| **TOTAL** | **99** | **49** | **50** | **50% Complete** |

