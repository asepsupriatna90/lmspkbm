🎓 MASTER BLUEPRINT — PKBM THI Integrated CMS + LMS + CBT Platform

> **Enterprise Educational Ecosystem** — Unified modular Laravel platform for PKBM operations combining CMS Website, LMS Learning System, CBT Examination Engine, Academic Management, Reporting, and Digital Administration.

---

## 📋 TABLE OF CONTENTS

1. System Overview
2. Core Architecture
3. Navigation Structure
4. Module Architecture
5. Database Blueprint
6. Role & Permission System
7. LMS Blueprint
8. CBT Blueprint
9. CMS Blueprint
10. Reporting & Analytics
11. Notification System
12. CTA Design System
13. UX Flow Rules
14. Development Phases
15. Scalability Strategy

---

# 🎯 SYSTEM OVERVIEW

## Platform Vision

PKBM THI Platform is designed as a:

- Modern digital PKBM ecosystem
- Integrated educational platform
- Centralized academic management system
- Scalable LMS + CBT infrastructure
- CMS-powered school website

## Core Systems

| System          | Function                                |
| --------------- | --------------------------------------- |
| CMS             | Website, articles, pages, announcements |
| LMS             | Online learning & progress tracking     |
| CBT             | Online examination engine               |
| Academic        | Academic structure management           |
| Reporting       | Reports & analytics                     |
| Media           | File & content management               |
| Notification    | Real-time notifications                 |
| User Management | Roles & permissions                     |

## Architecture Flow

```text
PUBLIC WEBSITE (CMS)
    ↓
AUTHENTICATION LAYER
    ↓
ROLE-BASED DASHBOARD
    ↓
ADMIN / TUTOR / PENGAWAS / SISWA PORTALS
    ↓
CORE MODULE SERVICES
```

---

# 🧭 NAVIGATION STRUCTURE

## ADMIN PANEL

```text
Dashboard

Akademik
├── Tahun Ajaran
├── Semester
├── Paket
├── Kelas
├── Mata Pelajaran
├── Jadwal
└── Kalender Akademik

Website
├── Artikel
├── Pengumuman
├── Galeri
├── Halaman
├── Banner
└── Tampilan Website

Pembelajaran
├── Modul
├── Tugas
├── Quiz
├── Progress
├── Nilai
└── Sertifikat

Ujian
├── Jadwal Ujian
├── Bank Soal
├── Paket Ujian
├── Token Ujian
├── Monitoring
└── Hasil Ujian

Data Pengguna
├── Siswa
├── Tutor
├── Pengawas
└── Alumni

Laporan
├── Akademik
├── Pembelajaran
├── Ujian
├── Aktivitas
└── Export Data

Pengaturan
├── Profil
├── Pengguna & Role
├── Website
├── Pembelajaran
├── Ujian
├── Integrasi
├── Backup & Restore
└── Sistem
```

## TUTOR PANEL

```text
Dashboard

Kelas Saya
├── Daftar Kelas
└── Detail Kelas

Pembelajaran
├── Modul Saya
├── Tugas Masuk
├── Review Submission
└── Beri Nilai

Ujian
├── Bank Soal Saya
└── Hasil Ujian Kelas
```

## PENGAWAS PANEL

```text
Dashboard

Ujian
├── Jadwal Pengawasan
├── Monitoring Ujian
└── Log Pengawasan
```

## SISWA PANEL

```text
Dashboard

Pembelajaran
├── Kelas Saya
├── Modul
├── Tugas
└── Quiz

Ujian
├── Jadwal Ujian
├── Kerjakan Ujian
└── Hasil Ujian

Progres
├── Status Belajar
└── Sertifikat
```

---

# 📦 MODULE ARCHITECTURE

```text
Modules/
├── Website/
├── CMS/
├── Core/
├── Academic/
├── Enrollment/
├── LMS/
├── CBT/
├── Reporting/
├── Media/
├── Notification/
└── Settings/
```

## Module Responsibilities

### Website Module
Public homepage, profile pages, public content, SEO pages, auth portal UI.

### CMS Module
Articles, announcements, banners, sliders, galleries, menus, pages, homepage management.

### Core Module
Authentication, dashboard layouts, middleware, role system, shared utilities.

### Academic Module
Tahun ajaran, semester, paket, kelas, mata pelajaran, jadwal, kalender akademik.

### Enrollment Module
Assign siswa to kelas, assign tutor to kelas.

### LMS Module
Modul pembelajaran, materi, video, tugas, quiz, refleksi, progress tracking.

### CBT Module
Ujian online, token ujian, bank soal, timer, monitoring, auto grading, hasil ujian.

### Reporting Module
Rapor, nilai akhir, rekap pembelajaran, analytics.

### Media Module
Upload gambar, media manager, dokumen, file pembelajaran.

### Notification Module
Email, WhatsApp, push notification, in-app notification.

### Settings Module
App settings, school identity, logo, themes, system preferences, backup.

---

# 🗄️ DATABASE BLUEPRINT

## Naming Rules

- Tables: plural (`students`, `classrooms`, `modules`)
- Models: singular (`Student`, `Classroom`, `Module`)
- Foreign keys: `user_id`, `classroom_id`, `module_id`
- Required columns: `created_at`, `updated_at`
- Optional: `deleted_at` (soft delete)

## Core Tables

```text
users
  - id
  - name
  - email
  - password
  - role (admin|tutor|pengawas|siswa)
  - is_active
  - email_verified_at
  - created_at
  - updated_at
```

## Academic Tables

```text
tahun_ajarans
  - id
  - name (contoh: 2024/2025 Ganjil)
  - slug
  - start_date
  - end_date
  - is_active
  - created_at
  - updated_at

semesters
  - id
  - tahun_ajaran_id
  - name (Ganjil|Genap)
  - slug
  - start_date
  - end_date
  - is_active
  - created_at
  - updated_at

pakets
  - id
  - name (Paket A|Paket B|Paket C)
  - slug
  - description
  - duration_months
  - is_active
  - created_at
  - updated_at

classrooms
  - id
  - paket_id
  - semester_id
  - name (contoh: Kelas 10A)
  - slug
  - description
  - is_active
  - created_at
  - updated_at

subjects
  - id
  - paket_id
  - name (contoh: Matematika)
  - slug
  - description
  - is_active
  - created_at
  - updated_at

classroom_subjects
  - id
  - classroom_id
  - subject_id
  - tutor_id
  - created_at
  - updated_at

academic_calendars
  - id
  - tahun_ajaran_id
  - semester_id
  - title
  - description
  - start_date
  - end_date
  - type (libur|ujian|kegiatan)
  - created_at
  - updated_at

schedules
  - id
  - classroom_subject_id
  - day (Senin|Selasa|...|Minggu)
  - start_time
  - end_time
  - created_at
  - updated_at
```

## User Tables

```text
students
  - id
  - user_id
  - nisn
  - nis
  - place_of_birth
  - date_of_birth
  - gender
  - phone
  - address
  - paket_id
  - status (aktif|lulus|keluar)
  - created_at
  - updated_at

tutors
  - id
  - user_id
  - nip
  - subject_specialty
  - phone
  - address
  - status (aktif|nonaktif)
  - created_at
  - updated_at

supervisors
  - id
  - user_id
  - nip
  - phone
  - status (aktif|nonaktif)
  - created_at
  - updated_at

alumni
  - id
  - student_id
  - graduation_date
  - certificate_number
  - created_at
  - updated_at

student_classrooms
  - id
  - student_id
  - classroom_id
  - status (aktif|lulus|keluar)
  - enrolled_at
  - created_at
  - updated_at
```

## LMS Tables

```text
modules
  - id
  - classroom_subject_id
  - title
  - slug
  - description
  - thumbnail
  - order
  - status (draft|review|published|archived)
  - published_at
  - created_at
  - updated_at

module_sections
  - id
  - module_id
  - type (materi|video|tugas|quiz|refleksi)
  - title
  - content
  - file_path
  - video_url
  - order
  - is_required
  - created_at
  - updated_at

assignment_submissions
  - id
  - module_section_id
  - student_id
  - file_path
  - notes
  - status (submitted|reviewed|returned)
  - score
  - feedback
  - submitted_at
  - reviewed_at
  - created_at
  - updated_at

quiz_attempts
  - id
  - module_section_id
  - student_id
  - score
  - total_questions
  - correct_answers
  - started_at
  - finished_at
  - created_at
  - updated_at

reflections
  - id
  - module_section_id
  - student_id
  - content
  - status (draft|submitted)
  - submitted_at
  - created_at
  - updated_at

learning_progress
  - id
  - student_id
  - module_id
  - status (not_started|in_progress|completed)
  - progress_percentage
  - completed_sections
  - total_sections
  - started_at
  - completed_at
  - created_at
  - updated_at
```

## CBT Tables

```text
question_banks
  - id
  - subject_id
  - tutor_id
  - title
  - description
  - question_count
  - created_at
  - updated_at

questions
  - id
  - question_bank_id
  - type (pg|essay|tf|matching)
  - question_text
  - options (JSON)
  - correct_answer
  - score
  - explanation
  - difficulty (mudah|sedang|sulit)
  - created_at
  - updated_at

exams
  - id
  - title
  - subject_id
  - classroom_id
  - duration_minutes
  - total_score
  - passing_score
  - shuffle_questions
  - show_result
  - status (draft|scheduled|active|finished)
  - created_at
  - updated_at

exam_questions
  - id
  - exam_id
  - question_id
  - score
  - order
  - created_at
  - updated_at

exam_tokens
  - id
  - exam_id
  - token
  - classroom_id
  - max_usage
  - usage_count
  - is_active
  - valid_from
  - valid_until
  - created_at
  - updated_at

exam_attempts
  - id
  - exam_id
  - student_id
  - token_id
  - started_at
  - finished_at
  - time_spent_seconds
  - total_score
  - correct_count
  - status (in_progress|submitted|timed_out)
  - is_passed
  - created_at
  - updated_at

exam_answers
  - id
  - exam_attempt_id
  - question_id
  - student_answer
  - score
  - is_correct
  - created_at
  - updated_at

exam_logs
  - id
  - exam_attempt_id
  - event_type (start|tab_switch|fullscreen_exit|submit|timeout)
  - event_data (JSON)
  - created_at
  - updated_at

exam_monitorings
  - id
  - exam_id
  - supervisor_id
  - classroom_id
  - notes
  - status (assigned|in_progress|finished)
  - started_at
  - finished_at
  - created_at
  - updated_at
```

## CMS Tables

```text
posts
  - id
  - title
  - slug
  - excerpt
  - body
  - thumbnail
  - category
  - status (draft|published|archived)
  - is_featured
  - published_at
  - author_id
  - created_at
  - updated_at

pages
  - id
  - title
  - slug
  - body
  - template
  - status (draft|published)
  - created_at
  - updated_at

announcements
  - id
  - title
  - body
  - type (info|urgent|exam)
  - is_active
  - published_at
  - expired_at
  - created_at
  - updated_at

banners
  - id
  - title
  - image
  - link
  - position (homepage|sidebar)
  - order
  - is_active
  - created_at
  - updated_at

galleries
  - id
  - title
  - description
  - created_at
  - updated_at

gallery_images
  - id
  - gallery_id
  - image
  - caption
  - order
  - created_at
  - updated_at

media_library
  - id
  - file_name
  - file_path
  - file_type
  - file_size
  - uploaded_by
  - created_at
  - updated_at
```

## Report Tables

```text
student_reports
  - id
  - student_id
  - classroom_id
  - semester_id
  - total_score
  - average_score
  - rank
  - status (lulus|tidak_lulus|proses)
  - generated_at
  - created_at
  - updated_at

activity_logs
  - id
  - user_id
  - module_type
  - action
  - description
  - ip_address
  - user_agent
  - created_at
  - updated_at
```

## Settings Tables

```text
general_settings
  - id
  - key
  - value
  - type (text|image|json)
  - group (general|academic|lms|cbt)
  - created_at
  - updated_at
```

---

# 🔐 ROLE & PERMISSION SYSTEM

## Roles

| Role      | Description                          |
| --------- | ------------------------------------ |
| admin     | Full system access                   |
| tutor     | Manage learning & grading            |
| pengawas  | Monitor CBT exams only               |
| siswa     | Learning & exam access               |

## Access Control Matrix

| Module        | Admin | Tutor | Pengawas | Siswa |
| ------------- | ----- | ----- | -------- | ----- |
| CMS           | ✅    | ❌    | ❌       | ❌    |
| Academic      | ✅    | 🔶    | ❌       | ❌    |
| Enrollment    | ✅    | ❌    | ❌       | ❌    |
| LMS           | 🔶    | ✅    | ❌       | ✅    |
| CBT           | 🔶    | 🔶    | ✅       | ✅    |
| Reporting     | ✅    | 🔶    | 🔶       | 🔶    |
| Settings      | ✅    | ❌    | ❌       | ❌    |

**Legend:**
- ✅ = Full access
- 🔶 = Partial access (view only, or own data only)
- ❌ = No access

## Permission Implementation Strategy

### Phase 1-5: Middleware-Based
```php
'role.admin'     => IsAdmin::class
'role.tutor'     => IsTutor::class
'role.pengawas'  => IsPengawas::class
'role.siswa'     => IsSiswa::class
```

### Phase 6+: Granular Permissions
Tambahkan permission table untuk partial access (🔶) seperti:
- `academic.view` (tutor bisa lihat tapi tidak edit)
- `cbt.view_results` (pengawas bisa lihat hasil)
- `report.view_own` (siswa lihat rapor sendiri)

---

# 🎓 LMS BLUEPRINT

## Learning Hierarchy

```text
PAKET (A/B/C)
  └── KELAS
       └── SEMESTER (Ganjil/Genap)
            └── MATA PELAJARAN
                 └── MODUL
                      ├── Materi
                      ├── Video
                      ├── Tugas
                      ├── Quiz
                      └── Refleksi
```

## Sequential Learning Flow

Siswa harus menyelesaikan urutan berikut sebelum modul berikutnya terbuka:

```text
Materi → Video → Tugas → Quiz → Refleksi → Modul Selesai → Modul Berikutnya
```

## Module Status Lifecycle

```text
Draft → Review → Published → Archived
```

## Module Content Structure

Setiap modul berisi section-section bertipe:
- `materi` — Konten teks/gambar/PDF
- `video` — Video pembelajaran (embed/URL)
- `tugas` — Assignment yang diupload siswa
- `quiz` — Quiz pilihan ganda/essay
- `refleksi` — Catatan refleksi siswa

## Progress Tracking

```text
learning_progress table:
- progress_percentage: 0-100
- status: not_started | in_progress | completed
- completed_sections / total_sections
```

---

# 🧠 CBT BLUEPRINT

## CBT Flow

```text
Admin buat Bank Soal
  → Admin buat Paket Ujian
  → Admin buat Jadwal Ujian
  → Admin generate Token
  → Pengawas monitoring ruangan
  → Siswa masukkan Token
  → Siswa kerjakan ujian (timer, random soal, anti-cheat)
  → Auto submit / manual submit
  → Auto grading (PG) + manual grading (Essay)
  → Hasil ujian
```

## Question Types

| Type     | Auto Grade | Description          |
| -------- | ---------- | -------------------- |
| pg       | ✅         | Pilihan ganda        |
| essay    | ❌         | Esai bebas           |
| tf       | ✅         | Benar/Salah          |
| matching | ✅         | Menjodohkan          |

## Security Features

- Token system (siswa harus masukkan token untuk mulai)
- Timer countdown
- Fullscreen detection
- Tab switching log
- Auto submit on timeout
- Random question order
- Random option order

## Exam Status Lifecycle

```text
Draft → Scheduled → Active → Finished
```

---

# 🎨 CMS BLUEPRINT

## Website Strategy

Homepage BUKAN hanya halaman login. Homepage harus menjadi:
- PKBM profile website
- LMS entry portal
- CBT entry portal
- Educational information portal

## Content Types

| Type         | Description                     |
| ------------ | ------------------------------- |
| Post         | Artikel berita dan informasi   |
| Page         | Halaman statis (profil, dll)   |
| Announcement | Pengumuman penting              |
| Banner       | Slider/banner homepage          |
| Gallery      | Dokumentasi foto kegiatan      |

## Homepage Sections (Future)

- Hero banner/slider
- Statistik PKBM (jumlah siswa, tutor, alumni)
- Pengumuman terbaru
- Artikel terbaru
- Galeri kegiatan
- CTA masuk ke LMS/CBT

---

# 📊 REPORTING & ANALYTICS

## Report Types

### Academic Reports
- Rekap kehadiran
- Laporan per kelas
- Laporan per semester

### LMS Reports
- Completion rate per modul
- Aktivitas tutor
- Durasi belajar siswa

### CBT Reports
- Rekap nilai ujian
- Peringkat siswa
- Analisis soal (difficulty index)

### System Reports
- Log aktivitas login
- Usage analytics
- Audit trail

---

# 🔔 NOTIFICATION SYSTEM

## Channels

| Channel    | Use Case                          |
| ---------- | ---------------------------------- |
| Email      | Notifikasi resmi, laporan         |
| WhatsApp   | Deadline, pengumuman mendesak     |
| In-App     | Real-time alert di dashboard       |
| Push (PWA) | Notifikasi browser (future)       |

## Event Examples

- Tugas baru dibuat
- Deadline tugas mendekat
- Quiz dinilai
- Ujian dijadwalkan
- Pengumuman baru dipublikasikan
- Nilai dirilis

---

# 🎨 CTA DESIGN SYSTEM

## Tujuan

Standarisasi perilaku dan penempatan Primary CTA di seluruh halaman PKBM THI untuk mengurangi kebingungan pengguna dan memastikan setiap halaman memiliki aksi utama yang actionable.

## Aturan Global CTA

1. **Satu Primary CTA per halaman** — jelas, action-based, verb-first, Bahasa Indonesia
2. **Secondary CTA opsional** — untuk tindakan pendukung (Export, Lihat Detail)
3. **ZERO `href="#"`** — semua CTA harus route valid atau trigger aksi nyata
4. **Teks CTA action-oriented** — mulai dengan kata kerja
5. **Prioritas visual** — Primary CTA lebih menonjol dari Secondary

## Role-Based Label Mapping

| Role      | Pola                        | Contoh                              |
| --------- | --------------------------- | ----------------------------------- |
| Admin     | Kelola ...                  | Kelola Tahun Ajaran, Kelola Kelas   |
| Tutor     | Review / Beri Nilai / Buat  | Review Submission, Beri Nilai       |
| Pengawas  | Monitor / Lihat             | Monitoring Ujian, Lihat Log         |
| Siswa     | Lanjutkan / Mulai / Kerjakan| Lanjutkan Belajar, Mulai Quiz       |

## UI Placement Rules

- **Primary CTA**: kanan atas header halaman (desktop/tablet)
- **Empty state**: Primary CTA di tengah area konten + Next Step hint
- **Mobile**: FAB kanan-bawah jika ruang header terbatas
- **Secondary CTA**: dekat Primary, tampilan outline/ghost

## Required Blade Components

- `resources/views/components/page-header.blade.php`
- `resources/views/components/empty-state.blade.php`
- `resources/views/components/placeholder-page.blade.php`

---

# 🧭 UX FLOW RULES

## Prinsip Utama

Setiap role punya **satu jalur utama** yang mudah dipahami. Tidak ada dead-end page. Setiap langkah harus mengubah status pekerjaan.

## Admin Flow

```text
Login → Dashboard → Akademik Landing → Tahun Ajaran → Semester → Kelas → Mata Pelajaran → Jadwal
```

Admin fokus ke struktur akademik. Menu lain (Website, Pembelajaran, Ujian, Laporan, Pengaturan) ada di sidebar tapi bukan jalur utama.

## Tutor Flow

```text
Login → Dashboard → Kelas Saya → Modul Saya → Tugas Masuk → Review Submission → Beri Nilai
```

Tutor fokus ke siklus mengajar. Kelas Saya adalah titik masuk utama.

## Pengawas Flow

```text
Login → Dashboard → Jadwal Pengawasan → Monitoring Ujian → Lihat Log
```

Pengawas fokus ke CBT monitoring saja.

## Siswa Flow

```text
Login → Dashboard → Continue Learning → Modul → Materi → Video → Tugas → Quiz → Refleksi → Result → Modul Berikutnya
```

Siswa fokus ke siklus belajar. Continue Learning adalah titik lanjut paling jelas.

## Alasan Penyederhanaan

- Jumlah klik berkurang
- Setiap langkah punya tujuan jelas
- Konsisten dengan fase pengembangan saat ini
- Menghindari dead-end page

---

# 🚀 DEVELOPMENT PHASES

## PHASE 1 — Foundation

**Build:**
- Laravel + Breeze + Tailwind + Alpine.js
- nwidart/laravel-modules setup
- Core module (auth, layouts, middleware)
- Website module (public landing page)
- CMS module (placeholder)
- Reusable Blade components
- Role-based redirect

**DO NOT build:**
- LMS logic
- CBT logic
- Enrollment logic
- Reporting logic

## PHASE 2 — Academic

**Build:**
- Tahun ajaran CRUD
- Semester CRUD
- Paket CRUD
- Kelas CRUD
- Mata pelajaran CRUD
- Kalender akademik

## PHASE 3 — Enrollment & CMS

**Build:**
- Siswa enrollment ke kelas
- Tutor assignment ke mata pelajaran
- Artikel CRUD
- Pengumuman CRUD
- Banner CRUD
- Galeri CRUD

## PHASE 4 — LMS

**Build:**
- Modul CRUD
- Section management (materi, video, tugas, quiz, refleksi)
- Sequential learning flow
- Progress tracking
- Assignment submission & review
- Quiz engine
- Reflection submission

## PHASE 5 — CBT

**Build:**
- Bank soal CRUD
- Paket ujian CRUD
- Token system
- Exam engine (timer, anti-cheat)
- Auto grading (PG, TF, matching)
- Manual grading (essay)
- Monitoring system
- Hasil ujian

## PHASE 6 — Reporting

**Build:**
- Rapor siswa
- Rekap nilai per kelas
- Rekap pembelajaran
- CBT analytics
- Export data

## PHASE 7 — Notification

**Build:**
- Email notification
- WhatsApp integration
- In-app notification

## PHASE 8 — API & Mobile

**Build:**
- REST API
- PWA support
- Android wrapper

## PHASE 9 — Advanced

**Build:**
- AI quiz generator
- AI analytics
- AI assistant
- Advanced features

---

# 🔮 SCALABILITY STRATEGY

## Mobile App

- PWA (Phase 8)
- Android wrapper (Phase 8)
- Offline sync (future)

## AI Features

- AI tutor assistant
- AI quiz generator
- AI analytics

## Integrations

- WhatsApp Gateway (Phase 7)
- Google Drive
- Firebase
- Zoom/Meet

---

# 📌 FINAL SYSTEM VISION

PKBM THI will become:

- Integrated PKBM digital ecosystem
- Modern LMS + CBT platform
- Scalable Laravel education system
- Centralized academic management
- Mobile-ready educational platform

---

**Last Updated:** May 10, 2026
**Status:** PHASE 1 — Foundation & Architecture
**Architecture:** Modular Laravel Enterprise Structure
**Next Focus:** Core Module + Website Module + CMS Placeholder
