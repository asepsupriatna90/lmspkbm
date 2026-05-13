# 🟢 SITEMAP OPTIMAL - RESTRUCTURED (To-Be)

## Tujuan Restrukturisasi
✅ Single naming convention per role  
✅ Menu items match routes exactly  
✅ No dead-end menu items  
✅ Hide placeholders (don't show in menu until Phase implementation)  
✅ Clear hierarchy: Role → Module → Feature  
✅ Consistent URL pattern: `/role/module/feature`  

---

# I. PROPOSED STRUCTURE

## URL Pattern Standard
```
Public routes:     /{route}
Admin routes:      /admin/{module}/{feature}
Tutor routes:      /tutor/{module}/{feature}
Siswa routes:      /siswa/{module}/{feature}
API routes:        /api/{version}/{resource}
```

### Modules (Standardized):
- `akademik` (Academic)
- `pembelajaran` (Learning - LMS)
- `ujian` (Exam - CBT)
- `website` (CMS)
- `pengaturan` (Settings)
- `pengguna` (Users)

---

# II. PUBLIC ROUTES (Unchanged)
```
GET  /                       → Website Home
GET  /program                → Program Info  
GET  /articles               → Articles Index
GET  /articles/{slug}        → Article Detail
GET  /announcements          → Announcements Index
GET  /announcements/{id}     → Announcement Detail
GET  /gallery                → Gallery
GET  /about                  → About Page
GET  /contact                → Contact Page
GET  /login                  → Login Form
GET  /register               → Register Form
POST /logout                 → Logout (protected)
```

---

# III. ADMIN PANEL - RESTRUCTURED

## A. Admin Dashboard (Core)
```
GET  /admin/dashboard        → Admin Dashboard (metrics + quick actions)
```

## B. Settings Module (`/admin/pengaturan/*`)
```
GET  /admin/pengaturan/profil       → School Profile
GET  /admin/pengaturan/role         → Role Management
GET  /admin/pengaturan/website      → Website Display
GET  /admin/pengaturan/pembelajaran → Learning Settings
GET  /admin/pengaturan/ujian        → Exam Settings
GET  /admin/pengaturan/integrasi    → Integration Settings
GET  /admin/pengaturan/backup       → Backup & Restore
GET  /admin/pengaturan/sistem       → System Info
```

## C. User Management Module (`/admin/pengguna/*`)
```
GET    /admin/pengguna                  → All Users
POST   /admin/pengguna                  → Create User
GET    /admin/pengguna/{user}/edit      → Edit User
PUT    /admin/pengguna/{user}           → Update User
DELETE /admin/pengguna/{user}           → Delete User

GET    /admin/pengguna/admin            → Admin Users
GET    /admin/pengguna/tutor            → Tutor Users
GET    /admin/pengguna/siswa            → Student Users
```

## D. Academic Module (`/admin/akademik/*`) - Phase 2+
```
GET    /admin/akademik                  → Redirect to tahun-ajaran
GET    /admin/akademik/tahun-ajaran     → Academic Year List ✅ ACTIVE
POST   /admin/akademik/tahun-ajaran     → Create Year
GET    /admin/akademik/tahun-ajaran/{id}/edit → Edit Year
PUT    /admin/akademik/tahun-ajaran/{id}      → Update Year
DELETE /admin/akademik/tahun-ajaran/{id}      → Delete Year
PATCH  /admin/akademik/tahun-ajaran/{id}/activate → Activate
PATCH  /admin/akademik/tahun-ajaran/{id}/archive → Archive

GET    /admin/akademik/semester         → Semester List [PLACEHOLDER]
GET    /admin/akademik/paket            → Package List [PLACEHOLDER]
GET    /admin/akademik/kelas            → Classroom List [PLACEHOLDER]
GET    /admin/akademik/mapel            → Subject List [PLACEHOLDER]
GET    /admin/akademik/jadwal           → Schedule List [PLACEHOLDER]
GET    /admin/akademik/kalender         → Academic Calendar [PLACEHOLDER]
```

## E. Enrollment Module (`/admin/penghubung/*`) - Phase 3+
```
GET    /admin/penghubung/siswa          → Student Enrollment [PLACEHOLDER]
GET    /admin/penghubung/tutor          → Tutor Assignment [PLACEHOLDER]
```

## F. Learning Module (`/admin/pembelajaran/*`) - Phase 4+
```
GET    /admin/pembelajaran               → LMS Dashboard
GET    /admin/pembelajaran/modul         → Module List ✅ ACTIVE
POST   /admin/pembelajaran/modul         → Create Module
GET    /admin/pembelajaran/modul/{id}/edit → Edit Module
PUT    /admin/pembelajaran/modul/{id}    → Update Module
DELETE /admin/pembelajaran/modul/{id}    → Delete Module

GET    /admin/pembelajaran/materi        → Material List ✅ ACTIVE
POST   /admin/pembelajaran/materi        → Create Material
GET    /admin/pembelajaran/tugas         → Assignment List ✅ ACTIVE
POST   /admin/pembelajaran/tugas         → Create Assignment
GET    /admin/pembelajaran/tugas/{id}/submissions → Submissions
POST   /admin/pembelajaran/tugas/submissions/{id}/grade → Grade

# Hidden Placeholders (not in menu yet):
GET    /admin/pembelajaran/quiz          → Quiz Management [PLACEHOLDER]
GET    /admin/pembelajaran/progres       → Progress Tracking [PLACEHOLDER]
GET    /admin/pembelajaran/nilai         → Grade Management [PLACEHOLDER]
GET    /admin/pembelajaran/sertifikat    → Certificate Mgmt [PLACEHOLDER]
```

## G. Exam Module (`/admin/ujian/*`) - Phase 5+
```
# Hidden Placeholders (not in menu until Phase 5):
GET    /admin/ujian/paket                → Exam Packages [PLACEHOLDER]
GET    /admin/ujian/soal                 → Question Bank [PLACEHOLDER]
GET    /admin/ujian/token                → Exam Tokens [PLACEHOLDER]
GET    /admin/ujian/hasil                → Exam Results [PLACEHOLDER]
GET    /admin/ujian/pengaturan           → CBT Settings [PLACEHOLDER]
```

## H. Website/CMS Module (`/admin/website/*`) - Phase 1+
```
GET    /admin/website/artikel            → Article List ✅ ACTIVE
POST   /admin/website/artikel            → Create Article
GET    /admin/website/artikel/{id}/edit  → Edit Article
PUT    /admin/website/artikel/{id}       → Update Article
DELETE /admin/website/artikel/{id}       → Delete Article

GET    /admin/website/pengumuman         → Announcement List ✅ ACTIVE
POST   /admin/website/pengumuman         → Create Announcement
GET    /admin/website/pengumuman/{id}/edit → Edit Announcement
PUT    /admin/website/pengumuman/{id}    → Update Announcement
DELETE /admin/website/pengumuman/{id}    → Delete Announcement
POST   /admin/website/pengumuman/{id}/publish → Publish Announcement

GET    /admin/website/kategori           → Category List ✅ ACTIVE
POST   /admin/website/kategori           → Create Category
GET    /admin/website/kategori/{id}/edit → Edit Category
PUT    /admin/website/kategori/{id}      → Update Category
DELETE /admin/website/kategori/{id}      → Delete Category

# Secondary Features (not in main menu):
GET    /admin/website/halaman            → Page List
GET    /admin/website/galeri             → Gallery
GET    /admin/website/banner             → Banners
GET    /admin/website/menu               → Menu Management
GET    /admin/website/tema               → Theme Editor
```

---

# IV. TUTOR PANEL - RESTRUCTURED

## A. Tutor Dashboard (Core)
```
GET  /tutor/dashboard        → Tutor Dashboard
  - Assigned Classes
  - Assigned Subjects
  - Recent Modules
  - Pending Grading
  - Teaching Schedule
```

## B. Learning Management (`/tutor/pembelajaran/*`)
```
GET    /tutor/pembelajaran               → Learning Dashboard
GET    /tutor/pembelajaran/modul         → My Modules
GET    /tutor/pembelajaran/materi        → Materials List
GET    /tutor/pembelajaran/tugas         → Assignments List
GET    /tutor/pembelajaran/tugas/{id}/submissions → Review Submissions
POST   /tutor/pembelajaran/tugas/submissions/{id}/grade → Grade Submission
GET    /tutor/pembelajaran/quiz          → Quiz Management
GET    /tutor/pembelajaran/progres       → Progress Tracking
GET    /tutor/pembelajaran/nilai         → Grade Management
GET    /tutor/pembelajaran/sertifikat    → Certificate Management
```

## C. Classes (`/tutor/kelas/*`) - Future
```
GET    /tutor/kelas                      → My Classes [PLACEHOLDER]
GET    /tutor/kelas/jadwal               → Teaching Schedule [PLACEHOLDER]
```

## D. Exam (`/tutor/ujian/*`) - Future
```
GET    /tutor/ujian/soal                 → Question Bank [PLACEHOLDER]
GET    /tutor/ujian/jadwal               → Exam Schedule [PLACEHOLDER]
GET    /tutor/ujian/hasil                → Exam Results [PLACEHOLDER]
```

### Tutor Sidebar Menu (Proposed)
```
📊 Dashboard

📚 Pembelajaran
  ├── Modul Saya
  ├── Materi
  ├── Tugas (dengan review submissions)
  ├── Quiz
  ├── Progress
  ├── Nilai
  └── Sertifikat

🎓 Kelas Saya [Coming Soon]
  ├── Daftar Kelas
  └── Jadwal Mengajar

📝 Ujian [Coming Soon]
  ├── Bank Soal
  ├── Jadwal Ujian
  └── Hasil Ujian
```

---

# V. SISWA PANEL - RESTRUCTURED

## A. Siswa Dashboard (Core)
```
GET  /siswa/dashboard        → Student Dashboard
  - Progress Stats
  - Current Classes
  - Enrolled Subjects
  - Today's Schedule
  - Quick Actions
```

## B. Learning Management (`/siswa/pembelajaran/*`)
```
GET    /siswa/pembelajaran               → Learning Dashboard
GET    /siswa/pembelajaran/modul         → Available Modules
GET    /siswa/pembelajaran/modul/{id}    → Module Detail
POST   /siswa/pembelajaran/modul/{id}/selesai → Mark Complete
GET    /siswa/pembelajaran/tugas         → My Assignments
POST   /siswa/pembelajaran/tugas/{id}/kumpul → Submit Assignment
GET    /siswa/pembelajaran/quiz          → Available Quiz
POST   /siswa/pembelajaran/quiz/{id}/kumpul  → Submit Quiz
GET    /siswa/pembelajaran/progres       → My Progress
GET    /siswa/pembelajaran/nilai         → My Grades
GET    /siswa/pembelajaran/sertifikat    → My Certificates
```

## C. Exam (`/siswa/ujian/*`) - Phase 5+
```
GET    /siswa/ujian                      → Available Exams [PLACEHOLDER]
GET    /siswa/ujian/{id}/mulai           → Start Exam [PLACEHOLDER]
GET    /siswa/ujian/{id}/hasil           → Exam Results [PLACEHOLDER]
```

## D. Profile (`/siswa/profil/*`) - Future
```
GET    /siswa/profil                     → My Profile [PLACEHOLDER]
GET    /siswa/profil/edit                → Edit Profile [PLACEHOLDER]
```

### Siswa Sidebar Menu (Proposed)
```
📊 Dashboard

📚 Pembelajaran
  ├── Modul Saya
  ├── Tugas
  ├── Quiz
  ├── Progress
  ├── Nilai
  └── Sertifikat

📋 Ujian [Coming Soon]

👤 Profil [Coming Soon]
```

---

# VI. API ROUTES (Proposed v1)
```
GET    /api/v1/tahun-ajaran              → Get all academic years
GET    /api/v1/tahun-ajaran/aktif        → Get active year
GET    /api/v1/tahun-ajaran/{id}         → Get specific year
GET    /api/v1/modul                     → Get modules (auth required)
GET    /api/v1/tugas                     → Get assignments
POST   /api/v1/tugas/{id}/kumpul         → Submit assignment
GET    /api/v1/progres                   → Get progress
```

---

# 📊 REORGANIZED STRUCTURE TABLE

| Module | Current | Proposed | Status |
|--|--|--|--|
| Public | `/` | `/` | ✅ No Change |
| Admin Dashboard | `/admin/dashboard` | `/admin/dashboard` | ✅ No Change |
| Settings | `/admin/settings/*` | `/admin/pengaturan/*` | 🟡 Rename for consistency |
| Users | `/admin/users/*` | `/admin/pengguna/*` | 🟡 Rename for consistency |
| CMS | `/admin/website/*` | `/admin/website/*` | ✅ Keep |
| Academic | `/admin/academic/*` | `/admin/akademik/*` | 🟡 Rename for consistency |
| Enrollment | `/admin/enrollment/*` | `/admin/penghubung/*` | 🟡 Rename for consistency |
| Learning | `/admin/pembelajaran/*` | `/admin/pembelajaran/*` | ✅ Keep (unify with /admin/lms) |
| Exam | `/admin/cbt/*` | `/admin/ujian/*` | 🟡 Rename for consistency |
| Tutor Learning | `/tutor/lms/*` | `/tutor/pembelajaran/*` | 🟡 Rename for consistency |
| Siswa Learning | `/siswa/lms/*` or `/lms/*` | `/siswa/pembelajaran/*` | 🟡 Unify routes |

---

# 🎯 KEY IMPROVEMENTS

## 1. Naming Consistency
✅ All modules use Indonesian names (akademik, pembelajaran, ujian, pengaturan, pengguna)  
✅ All routes follow: `/role/module/feature`  
✅ No more `/admin/lms/`, `/admin/cms/` confusion  
✅ Tutor/Siswa routes aligned with Admin naming  

## 2. Menu vs Route Alignment
✅ Every menu item has exactly one route  
✅ Every active route appears in menu  
✅ Future placeholders HIDDEN from menu  
✅ "Coming Soon" labels clear  

## 3. URL Standardization
```
❌ /admin/settings/xxx          → 🟢 /admin/pengaturan/xxx
❌ /admin/users/xxx             → 🟢 /admin/pengguna/xxx
❌ /admin/academic/xxx          → 🟢 /admin/akademik/xxx
❌ /admin/cbt/xxx               → 🟢 /admin/ujian/xxx
❌ /admin/lms/xxx               → 🟢 /admin/pembelajaran/xxx (unify)
❌ /tutor/lms/xxx               → 🟢 /tutor/pembelajaran/xxx
❌ /siswa/lms/xxx OR /lms/xxx   → 🟢 /siswa/pembelajaran/xxx (unify)
```

## 4. Dead-End Elimination
❌ `/siswa/lms/progress` (menu disabled)  → 🟢 Enabled in menu  
❌ `/siswa/lms/grades` (menu disabled)     → 🟢 Enabled in menu  
❌ `/siswa/lms/certificates` (disabled)    → 🟢 Enabled in menu  

## 5. Phase-Based Menu
- Phase 1-4: Only active menu items shown
- Placeholder routes exist but hidden from menu
- "Coming Soon" badges for future modules
- Clear development roadmap visibility

---

# ✅ IMPLEMENTATION CHECKLIST

## Rename Routes (Priority: High)
- [ ] `/admin/settings/*` → `/admin/pengaturan/*` (with redirect)
- [ ] `/admin/users/*` → `/admin/pengguna/*` (with redirect)
- [ ] `/admin/academic/*` → `/admin/akademik/*` (with redirect)
- [ ] `/admin/cbt/*` → `/admin/ujian/*` (with redirect)
- [ ] Remove `/admin/lms/*` redirects (consolidate to `/admin/pembelajaran/*`)
- [ ] `/tutor/lms/*` → `/tutor/pembelajaran/*` (with redirect)
- [ ] `/siswa/lms/*` → `/siswa/pembelajaran/*` (with redirect, unify with `/lms/*`)

## Update Sidebars (Priority: High)
- [ ] Admin sidebar: Use new route names, reorganize menu
- [ ] Tutor sidebar: Add "Coming Soon" labels, enable all active routes
- [ ] Siswa sidebar: Enable progress/grades/certificates, add labels

## Hide Placeholders (Priority: Medium)
- [ ] LMS placeholders (quiz, progress, grades) - hide from menu
- [ ] CBT placeholders - hide from menu
- [ ] Future modules - add "Coming Soon" tag

## Update Controllers/Views (Priority: Medium)
- [ ] Update route references in controllers
- [ ] Update view path references
- [ ] Create breadcrumbs for new structure

## Add Redirects (Priority: Low - for backward compatibility)
- [ ] Old settings routes → new pengaturan routes
- [ ] Old user routes → new pengguna routes
- [ ] Old academic routes → new akademik routes
- [ ] Old CBT routes → new ujian routes

