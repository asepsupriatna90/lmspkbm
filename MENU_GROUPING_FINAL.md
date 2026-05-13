# 📋 FINAL MENU GROUPING - IMPLEMENTASI

## Struktur Menu Final Per Module & Role

---

# I. ADMIN SIDEBAR MENU (Final)

```json
{
  "brand": "PKBM THI Admin",
  "brandIcon": "fas fa-shield-alt",
  "items": [
    {
      "title": "Dashboard",
      "icon": "fas fa-home",
      "route": "admin.dashboard",
      "url": "/admin/dashboard"
    },
    {
      "key": "akademik",
      "title": "Akademik",
      "icon": "fas fa-university",
      "submenu": [
        {
          "title": "Tahun Ajaran",
          "route": "admin.academic.tahun-ajaran.index",
          "url": "/admin/akademik/tahun-ajaran",
          "status": "active"
        },
        {
          "title": "Semester",
          "route": "admin.academic.semester.index",
          "url": "/admin/akademik/semester",
          "status": "coming-soon"
        },
        {
          "title": "Paket",
          "route": "admin.academic.paket.index",
          "url": "/admin/akademik/paket",
          "status": "coming-soon"
        },
        {
          "title": "Kelas",
          "route": "admin.academic.kelas.index",
          "url": "/admin/akademik/kelas",
          "status": "coming-soon"
        },
        {
          "title": "Mata Pelajaran",
          "route": "admin.academic.mapel.index",
          "url": "/admin/akademik/mapel",
          "status": "coming-soon"
        },
        {
          "title": "Jadwal",
          "route": "admin.academic.jadwal.index",
          "url": "/admin/akademik/jadwal",
          "status": "coming-soon"
        },
        {
          "title": "Kalender Akademik",
          "route": "admin.academic.kalender.index",
          "url": "/admin/akademik/kalender",
          "status": "coming-soon"
        }
      ]
    },
    {
      "key": "penghubung",
      "title": "Enrollment",
      "icon": "fas fa-link",
      "submenu": [
        {
          "title": "Pendaftaran Siswa",
          "route": "admin.enrollment.students.index",
          "url": "/admin/penghubung/siswa",
          "status": "coming-soon"
        },
        {
          "title": "Penugasan Tutor",
          "route": "admin.enrollment.tutors.index",
          "url": "/admin/penghubung/tutor",
          "status": "coming-soon"
        }
      ]
    },
    {
      "key": "pembelajaran",
      "title": "Pembelajaran",
      "icon": "fas fa-book",
      "submenu": [
        {
          "title": "Modul",
          "route": "admin.pembelajaran.modules.index",
          "url": "/admin/pembelajaran/modul",
          "status": "active"
        },
        {
          "title": "Materi",
          "route": "admin.pembelajaran.materials.index",
          "url": "/admin/pembelajaran/materi",
          "status": "active"
        },
        {
          "title": "Tugas",
          "route": "admin.pembelajaran.assignments.index",
          "url": "/admin/pembelajaran/tugas",
          "status": "active"
        },
        {
          "title": "Quiz",
          "route": "admin.pembelajaran.quizzes.index",
          "url": "/admin/pembelajaran/quiz",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Progress",
          "route": "admin.pembelajaran.progress.index",
          "url": "/admin/pembelajaran/progres",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Nilai",
          "route": "admin.pembelajaran.grades.index",
          "url": "/admin/pembelajaran/nilai",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Sertifikat",
          "route": "admin.pembelajaran.certificates.index",
          "url": "/admin/pembelajaran/sertifikat",
          "status": "coming-soon",
          "disabled": true
        }
      ]
    },
    {
      "key": "ujian",
      "title": "Ujian",
      "icon": "fas fa-clipboard-check",
      "submenu": [
        {
          "title": "Paket Ujian",
          "route": "admin.cbt.exams.index",
          "url": "/admin/ujian/paket",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Bank Soal",
          "route": "admin.cbt.question-banks.index",
          "url": "/admin/ujian/soal",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Token Ujian",
          "route": "admin.cbt.tokens.index",
          "url": "/admin/ujian/token",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Hasil Ujian",
          "route": "admin.cbt.results.index",
          "url": "/admin/ujian/hasil",
          "status": "coming-soon",
          "disabled": true
        }
      ]
    },
    {
      "key": "website",
      "title": "Website",
      "icon": "fas fa-globe",
      "submenu": [
        {
          "title": "Artikel",
          "route": "admin.website.articles.index",
          "url": "/admin/website/artikel",
          "status": "active"
        },
        {
          "title": "Pengumuman",
          "route": "admin.website.announcements.index",
          "url": "/admin/website/pengumuman",
          "status": "active"
        },
        {
          "title": "Kategori",
          "route": "admin.website.categories.index",
          "url": "/admin/website/kategori",
          "status": "active"
        },
        {
          "title": "Halaman",
          "route": "admin.website.pages.index",
          "url": "/admin/website/halaman",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Galeri",
          "route": "admin.website.gallery.index",
          "url": "/admin/website/galeri",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Banner",
          "route": "admin.website.banners.index",
          "url": "/admin/website/banner",
          "status": "coming-soon",
          "disabled": true
        }
      ]
    },
    {
      "key": "pengguna",
      "title": "Data Pengguna",
      "icon": "fas fa-users",
      "submenu": [
        {
          "title": "Semua Pengguna",
          "route": "admin.users.index",
          "url": "/admin/pengguna",
          "status": "active"
        },
        {
          "title": "Admin",
          "route": "admin.users.admin.index",
          "url": "/admin/pengguna/admin",
          "status": "active"
        },
        {
          "title": "Tutor",
          "route": "admin.users.tutors.index",
          "url": "/admin/pengguna/tutor",
          "status": "active"
        },
        {
          "title": "Siswa",
          "route": "admin.users.students.index",
          "url": "/admin/pengguna/siswa",
          "status": "active"
        }
      ]
    },
    {
      "key": "pengaturan",
      "title": "Pengaturan",
      "icon": "fas fa-cogs",
      "submenu": [
        {
          "title": "Profil Sekolah",
          "route": "admin.settings.identity",
          "url": "/admin/pengaturan/profil",
          "status": "active"
        },
        {
          "title": "Role & Akses",
          "route": "admin.settings.roles",
          "url": "/admin/pengaturan/role",
          "status": "active"
        },
        {
          "title": "Website",
          "route": "admin.settings.website",
          "url": "/admin/pengaturan/website",
          "status": "active"
        },
        {
          "title": "Pembelajaran",
          "route": "admin.settings.learning",
          "url": "/admin/pengaturan/pembelajaran",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Ujian",
          "route": "admin.settings.exam",
          "url": "/admin/pengaturan/ujian",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Integrasi",
          "route": "admin.settings.integration",
          "url": "/admin/pengaturan/integrasi",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Backup & Restore",
          "route": "admin.settings.backup",
          "url": "/admin/pengaturan/backup",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Sistem",
          "route": "admin.settings.system",
          "url": "/admin/pengaturan/sistem",
          "status": "active"
        }
      ]
    }
  ]
}
```

---

# II. TUTOR SIDEBAR MENU (Final)

```json
{
  "brand": "PKBM Tutor",
  "brandIcon": "fas fa-chalkboard-teacher",
  "items": [
    {
      "title": "Dashboard",
      "icon": "fas fa-home",
      "route": "tutor.dashboard",
      "url": "/tutor/dashboard",
      "status": "active"
    },
    {
      "key": "pembelajaran",
      "title": "Pembelajaran",
      "icon": "fas fa-book",
      "submenu": [
        {
          "title": "Modul Saya",
          "route": "tutor.lms.modules",
          "url": "/tutor/pembelajaran/modul",
          "status": "active"
        },
        {
          "title": "Materi",
          "route": "tutor.lms.materials",
          "url": "/tutor/pembelajaran/materi",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Tugas",
          "route": "tutor.lms.assignments",
          "url": "/tutor/pembelajaran/tugas",
          "status": "active"
        },
        {
          "title": "Quiz",
          "route": "tutor.lms.quizzes",
          "url": "/tutor/pembelajaran/quiz",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Progress",
          "route": "tutor.lms.progress",
          "url": "/tutor/pembelajaran/progres",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Nilai",
          "route": "tutor.lms.grades",
          "url": "/tutor/pembelajaran/nilai",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Sertifikat",
          "route": "tutor.lms.certificates",
          "url": "/tutor/pembelajaran/sertifikat",
          "status": "coming-soon",
          "disabled": true
        }
      ]
    },
    {
      "key": "kelas",
      "title": "Kelas Saya",
      "icon": "fas fa-chalkboard-teacher",
      "status": "coming-soon",
      "badge": "Coming Soon",
      "submenu": [
        {
          "title": "Daftar Kelas",
          "route": "tutor.classes",
          "url": "/tutor/kelas",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Jadwal Mengajar",
          "route": "tutor.schedule",
          "url": "/tutor/jadwal",
          "status": "coming-soon",
          "disabled": true
        }
      ]
    },
    {
      "key": "ujian",
      "title": "Ujian",
      "icon": "fas fa-file-alt",
      "status": "coming-soon",
      "badge": "Coming Soon",
      "submenu": [
        {
          "title": "Bank Soal",
          "route": "tutor.exam.questions",
          "url": "/tutor/ujian/soal",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Jadwal Ujian",
          "route": "tutor.exam.schedule",
          "url": "/tutor/ujian/jadwal",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Hasil Ujian",
          "route": "tutor.exam.results",
          "url": "/tutor/ujian/hasil",
          "status": "coming-soon",
          "disabled": true
        }
      ]
    }
  ]
}
```

---

# III. SISWA SIDEBAR MENU (Final)

```json
{
  "brand": "PKBM Student",
  "brandIcon": "fas fa-user-graduate",
  "items": [
    {
      "title": "Dashboard",
      "icon": "fas fa-home",
      "route": "siswa.dashboard",
      "url": "/siswa/dashboard",
      "status": "active"
    },
    {
      "key": "pembelajaran",
      "title": "Pembelajaran",
      "icon": "fas fa-book",
      "submenu": [
        {
          "title": "Modul Saya",
          "route": "siswa.lms.modules",
          "url": "/siswa/pembelajaran/modul",
          "status": "active"
        },
        {
          "title": "Tugas",
          "route": "siswa.lms.assignments",
          "url": "/siswa/pembelajaran/tugas",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Quiz",
          "route": "siswa.lms.quizzes",
          "url": "/siswa/pembelajaran/quiz",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Progress",
          "route": "siswa.lms.progress",
          "url": "/siswa/pembelajaran/progres",
          "status": "active"
        },
        {
          "title": "Nilai",
          "route": "siswa.lms.grades",
          "url": "/siswa/pembelajaran/nilai",
          "status": "active"
        },
        {
          "title": "Sertifikat",
          "route": "siswa.lms.certificates",
          "url": "/siswa/pembelajaran/sertifikat",
          "status": "active"
        }
      ]
    },
    {
      "key": "ujian",
      "title": "Ujian Online",
      "icon": "fas fa-file-alt",
      "status": "coming-soon",
      "badge": "Coming Soon",
      "submenu": [
        {
          "title": "Ujian Tersedia",
          "route": "siswa.exam.list",
          "url": "/siswa/ujian",
          "status": "coming-soon",
          "disabled": true
        },
        {
          "title": "Hasil Ujian",
          "route": "siswa.exam.results",
          "url": "/siswa/ujian/hasil",
          "status": "coming-soon",
          "disabled": true
        }
      ]
    },
    {
      "key": "profil",
      "title": "Profil",
      "icon": "fas fa-user",
      "status": "coming-soon",
      "badge": "Coming Soon",
      "url": "/siswa/profil",
      "disabled": true
    }
  ]
}
```

---

# IV. ROUTE TO MENU MAPPING

## Admin Routes & Menu Items
```
✅ /admin/dashboard                    → Dashboard (single item)
✅ /admin/akademik/tahun-ajaran        → Akademik > Tahun Ajaran
⏳ /admin/akademik/semester             → Akademik > Semester (coming)
⏳ /admin/akademik/paket                → Akademik > Paket (coming)
⏳ /admin/akademik/kelas               → Akademik > Kelas (coming)
⏳ /admin/akademik/mapel               → Akademik > Mata Pelajaran (coming)
⏳ /admin/akademik/jadwal              → Akademik > Jadwal (coming)
⏳ /admin/akademik/kalender            → Akademik > Kalender (coming)
✅ /admin/pembelajaran/modul           → Pembelajaran > Modul
✅ /admin/pembelajaran/materi          → Pembelajaran > Materi
✅ /admin/pembelajaran/tugas           → Pembelajaran > Tugas
⏳ /admin/pembelajaran/quiz            → Pembelajaran > Quiz (coming)
⏳ /admin/pembelajaran/progres         → Pembelajaran > Progress (coming)
⏳ /admin/pembelajaran/nilai           → Pembelajaran > Nilai (coming)
⏳ /admin/pembelajaran/sertifikat      → Pembelajaran > Sertifikat (coming)
⏳ /admin/ujian/paket                  → Ujian > Paket (coming)
⏳ /admin/ujian/soal                   → Ujian > Bank Soal (coming)
⏳ /admin/ujian/token                  → Ujian > Token (coming)
⏳ /admin/ujian/hasil                  → Ujian > Hasil (coming)
✅ /admin/website/artikel              → Website > Artikel
✅ /admin/website/pengumuman           → Website > Pengumuman
✅ /admin/website/kategori             → Website > Kategori
⏳ /admin/website/halaman              → Website > Halaman (coming)
⏳ /admin/website/galeri               → Website > Galeri (coming)
⏳ /admin/website/banner               → Website > Banner (coming)
✅ /admin/pengguna                     → Data Pengguna > Semua
✅ /admin/pengguna/admin               → Data Pengguna > Admin
✅ /admin/pengguna/tutor               → Data Pengguna > Tutor
✅ /admin/pengguna/siswa               → Data Pengguna > Siswa
✅ /admin/pengaturan/profil            → Pengaturan > Profil
✅ /admin/pengaturan/role              → Pengaturan > Role & Akses
✅ /admin/pengaturan/website           → Pengaturan > Website
⏳ /admin/pengaturan/pembelajaran      → Pengaturan > Pembelajaran (coming)
⏳ /admin/pengaturan/ujian             → Pengaturan > Ujian (coming)
⏳ /admin/pengaturan/integrasi         → Pengaturan > Integrasi (coming)
⏳ /admin/pengaturan/backup            → Pengaturan > Backup (coming)
✅ /admin/pengaturan/sistem            → Pengaturan > Sistem
```

## Tutor Routes & Menu Items
```
✅ /tutor/dashboard                    → Dashboard (single item)
✅ /tutor/pembelajaran/modul           → Pembelajaran > Modul Saya
⏳ /tutor/pembelajaran/materi          → Pembelajaran > Materi (coming)
✅ /tutor/pembelajaran/tugas           → Pembelajaran > Tugas
⏳ /tutor/pembelajaran/quiz            → Pembelajaran > Quiz (coming)
⏳ /tutor/pembelajaran/progres         → Pembelajaran > Progress (coming)
⏳ /tutor/pembelajaran/nilai           → Pembelajaran > Nilai (coming)
⏳ /tutor/pembelajaran/sertifikat      → Pembelajaran > Sertifikat (coming)
⏳ /tutor/kelas                        → Kelas Saya > Daftar (coming)
⏳ /tutor/jadwal                       → Kelas Saya > Jadwal (coming)
⏳ /tutor/ujian/soal                   → Ujian > Bank Soal (coming)
⏳ /tutor/ujian/jadwal                 → Ujian > Jadwal (coming)
⏳ /tutor/ujian/hasil                  → Ujian > Hasil (coming)
```

## Siswa Routes & Menu Items
```
✅ /siswa/dashboard                    → Dashboard (single item)
✅ /siswa/pembelajaran/modul           → Pembelajaran > Modul Saya
⏳ /siswa/pembelajaran/tugas           → Pembelajaran > Tugas (coming)
⏳ /siswa/pembelajaran/quiz            → Pembelajaran > Quiz (coming)
✅ /siswa/pembelajaran/progres         → Pembelajaran > Progress
✅ /siswa/pembelajaran/nilai           → Pembelajaran > Nilai
✅ /siswa/pembelajaran/sertifikat      → Pembelajaran > Sertifikat
⏳ /siswa/ujian                        → Ujian Online > Ujian (coming)
⏳ /siswa/ujian/hasil                  → Ujian Online > Hasil (coming)
⏳ /siswa/profil                       → Profil (coming)
```

---

# V. MENU STATUS CODES

```
✅ ACTIVE      = Fully implemented, shown in menu
⏳ COMING SOON = Placeholder exists, hidden from menu, shows "Coming Soon" badge
❌ NOT STARTED = Not implemented, no route, no menu item
🔄 REDIRECT    = Old route redirects to new route for backward compatibility
```

---

# VI. IMPLEMENTATION PRIORITY

## Phase 1 (Immediate - Menu Fixes)
- [ ] Update Admin sidebar component with new routes & "Coming Soon" badges
- [ ] Update Tutor sidebar component with enabled routes & badges
- [ ] Update Siswa sidebar component with enabled routes & badges
- [ ] Fix Siswa Progress/Grades/Certificates enabled in menu
- [ ] Add "Coming Soon" visual indicators

## Phase 2 (Route Consolidation - Update Routes)
- [ ] Rename all `/admin/settings/` → `/admin/pengaturan/`
- [ ] Rename all `/admin/users/` → `/admin/pengguna/`
- [ ] Rename all `/admin/academic/` → `/admin/akademik/`
- [ ] Rename all `/admin/cbt/` → `/admin/ujian/`
- [ ] Consolidate `/admin/lms/` into `/admin/pembelajaran/`
- [ ] Rename `/tutor/lms/` → `/tutor/pembelajaran/`
- [ ] Unify `/siswa/lms/` and `/lms/` into `/siswa/pembelajaran/`

## Phase 3 (Backward Compatibility)
- [ ] Add route redirects for old URLs
- [ ] Update all hardcoded route() calls in controllers
- [ ] Update all href links in Blade templates

## Phase 4 (Documentation & Testing)
- [ ] Update route documentation
- [ ] Test all menu items
- [ ] Verify no broken links
- [ ] Update dev handbook

