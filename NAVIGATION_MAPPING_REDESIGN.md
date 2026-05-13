# Navigation Mapping Audit & Redesign - PKBM THI

Tanggal: 2026-05-11
Status: Implemented (sidebar) + Final Mapping (document)

## 1) Sidebar Structure Lama (Audit)

### Admin (lama)
- Dashboard
- Akademik: Tahun Ajaran, Semester, Paket, Kelas, Mata Pelajaran, Jadwal, Kalender Akademik
- Website: Artikel, Pengumuman, Galeri, Halaman, Banner, Tampilan Website
- Pembelajaran: Modul, Tugas, Quiz, Progress, Nilai, Sertifikat
- Ujian: Jadwal Ujian (disabled), Bank Soal, Paket Ujian, Token Ujian (disabled), Monitoring (disabled), Hasil Ujian (disabled)
- Data Pengguna: Siswa, Tutor, Pengawas (disabled), Alumni (disabled)
- Laporan: semua disabled
- Pengaturan: Profil, Pengguna & Role, Website, Pembelajaran (disabled), Ujian (disabled), Integrasi (disabled), Backup & Restore, Sistem

Temuan audit admin:
- Submenu Website belum memuat Kategori, padahal route tersedia.
- Submenu Pembelajaran belum memuat Materi, padahal route tersedia.
- Enrollment punya route, tetapi belum ada menu.
- Beberapa submenu disabled valid, tetapi belum diberi pola grouping modul yang konsisten lintas role.

### Tutor (lama)
- Dashboard
- Kelas Saya: Daftar Kelas (disabled), Jadwal Mengajar (disabled)
- Materi Pembelajaran: Modul, Tugas, Quiz, Progress
- Ujian: semua disabled

Temuan audit tutor:
- Ada link Diskusi pada varian sidebar lama lain yang tidak punya route (potensi dead-end).
- Submenu pembelajaran belum konsisten dengan siswa/admin (missing Materi, Nilai, Sertifikat).
- Sebagian item submenu tidak memiliki key route untuk active-state yang konsisten.

### Siswa (lama)
- Dashboard
- Modul Pembelajaran
- Tugas
- Quiz
- Ujian Online (disabled)
- Progress Belajar
- Nilai
- Sertifikat
- Profil (disabled)

Temuan audit siswa:
- Struktur campuran (flat menu), belum dikelompokkan per modul.
- Tidak konsisten dengan pola admin/tutor yang memakai submenu modul.

## 2) Sidebar Structure Baru (Final)

Semua role menggunakan pola konsisten:
- Item tunggal: Dashboard
- Group modul: Pembelajaran, Ujian
- Item disabled selalu non-link (Coming Soon)
- Tidak ada menu aktif yang mengarah ke halaman tidak tersedia

### Admin (final)
- Dashboard -> admin.dashboard
- Akademik
  - Tahun Ajaran -> admin.academic.tahun-ajaran.index
  - Semester -> admin.academic.semester.index
  - Paket -> admin.academic.paket.index
  - Kelas -> admin.academic.kelas.index
  - Mata Pelajaran -> admin.academic.mapel.index
  - Jadwal -> admin.academic.jadwal.index
  - Kalender Akademik -> admin.academic.kalender.index
- Website
  - Artikel -> admin.website.articles.index
  - Pengumuman -> admin.website.announcements.index
  - Kategori -> admin.website.categories.index
  - Galeri -> admin.website.gallery.index
  - Halaman -> admin.website.pages.index
  - Banner -> admin.website.banners.index
  - Tampilan Website -> admin.website.settings
- Enrollment
  - Pendaftaran Siswa -> admin.enrollment.students.index
  - Penugasan Tutor -> admin.enrollment.tutors.index
- Pembelajaran
  - Modul -> admin.pembelajaran.modules.index
  - Materi -> admin.pembelajaran.materials.index
  - Tugas -> admin.pembelajaran.assignments.index
  - Quiz -> admin.pembelajaran.quizzes.index
  - Progress -> admin.pembelajaran.progress.index
  - Nilai -> admin.pembelajaran.grades.index
  - Sertifikat -> admin.pembelajaran.certificates.index
- Ujian
  - Jadwal Ujian -> Coming Soon
  - Bank Soal -> admin.cbt.question-banks.index
  - Paket Ujian -> admin.cbt.exams.index
  - Token Ujian -> Coming Soon
  - Monitoring -> Coming Soon
  - Hasil Ujian -> Coming Soon
- Data Pengguna
  - Siswa -> admin.users.students.index
  - Tutor -> admin.users.tutors.index
  - Pengawas -> Coming Soon
  - Alumni -> Coming Soon
- Laporan (Coming Soon)
- Pengaturan
  - Profil -> admin.settings.identity
  - Pengguna & Role -> admin.settings.roles
  - Website -> admin.settings.website
  - Pembelajaran -> Coming Soon
  - Ujian -> Coming Soon
  - Integrasi -> Coming Soon
  - Backup & Restore -> admin.settings.backup
  - Sistem -> admin.settings.system

### Tutor (final)
- Dashboard -> tutor.dashboard
- Pembelajaran
  - Modul -> tutor.lms.modules
  - Materi -> tutor.lms.materials
  - Tugas -> tutor.lms.assignments
  - Quiz -> tutor.lms.quizzes
  - Progress -> tutor.lms.progress
  - Nilai -> tutor.lms.grades
  - Sertifikat -> tutor.lms.certificates
- Kelas Saya
  - Daftar Kelas -> Coming Soon
  - Jadwal Mengajar -> Coming Soon
- Ujian
  - Bank Soal -> Coming Soon
  - Jadwal Ujian -> Coming Soon
  - Hasil Ujian -> Coming Soon

### Siswa (final)
- Dashboard -> siswa.dashboard
- Pembelajaran
  - Modul -> siswa.lms.modules
  - Materi -> siswa.lms.materials
  - Tugas -> siswa.lms.assignments
  - Quiz -> siswa.lms.quizzes
  - Progress -> siswa.lms.progress
  - Nilai -> siswa.lms.grades
  - Sertifikat -> siswa.lms.certificates
- Ujian Online
  - Ujian Tersedia -> Coming Soon
  - Hasil Ujian -> Coming Soon
- Profil -> Coming Soon

## 3) Submenu Grouping per Module

### Core
- Dashboard (admin, tutor, siswa)

### Academic
- Tahun Ajaran, Semester, Paket, Kelas, Mata Pelajaran, Jadwal, Kalender Akademik (admin)

### Enrollment
- Pendaftaran Siswa, Penugasan Tutor (admin)

### CMS/Website
- Artikel, Pengumuman, Kategori, Halaman, Galeri, Banner, Tampilan Website (admin)

### LMS/Pembelajaran
- Admin: Modul, Materi, Tugas, Quiz, Progress, Nilai, Sertifikat
- Tutor: Modul, Materi, Tugas, Quiz, Progress, Nilai, Sertifikat
- Siswa: Modul, Materi, Tugas, Quiz, Progress, Nilai, Sertifikat

### CBT/Ujian
- Admin: Bank Soal, Paket Ujian, plus placeholder operasional ujian
- Tutor: placeholder ujian
- Siswa: placeholder ujian

### User Management
- Siswa, Tutor, (future: Pengawas, Alumni)

### Settings
- Profil, Role, Website, Backup, Sistem (+ placeholder modul lanjutan)

### Reporting
- Placeholder sampai phase implementasi

## 4) Breadcrumb Navigation Flow

Standar breadcrumb lintas modul:
- Dashboard sebagai root role-based
- Urutan: Role Dashboard > Module > Section > Page > Action

### Admin
- Dashboard: Admin Dashboard
- Akademik list: Admin Dashboard > Akademik > Tahun Ajaran
- Akademik form: Admin Dashboard > Akademik > Tahun Ajaran > Buat
- Website edit: Admin Dashboard > Website > Artikel > Edit
- Pembelajaran submissions: Admin Dashboard > Pembelajaran > Tugas > Submission
- Pengaturan sistem: Admin Dashboard > Pengaturan > Sistem

### Tutor
- Dashboard: Tutor Dashboard
- Modul: Tutor Dashboard > Pembelajaran > Modul
- Tugas: Tutor Dashboard > Pembelajaran > Tugas
- Penilaian: Tutor Dashboard > Pembelajaran > Tugas > Submission > Nilai

### Siswa
- Dashboard: Siswa Dashboard
- Modul list: Siswa Dashboard > Pembelajaran > Modul
- Modul detail: Siswa Dashboard > Pembelajaran > Modul > Detail
- Pengumpulan tugas: Siswa Dashboard > Pembelajaran > Tugas > Kerjakan
- Nilai: Siswa Dashboard > Pembelajaran > Nilai

## 5) Page-to-Page Navigation Map

### Admin navigation map
- Login -> Admin Dashboard
- Admin Dashboard -> Akademik -> Tahun Ajaran -> Create/Edit/Show -> Back ke list
- Admin Dashboard -> Website -> Artikel/Pengumuman/Kategori/Halaman/Galeri/Banner -> Create/Edit -> Back ke list
- Admin Dashboard -> Pembelajaran -> Modul/Materi/Tugas -> Create/Edit -> Submissions/Grading -> Back ke list
- Admin Dashboard -> Enrollment -> Pendaftaran Siswa/Penugasan Tutor -> Back ke dashboard
- Admin Dashboard -> Pengguna -> Siswa/Tutor -> Edit/Delete -> Back ke list
- Admin Dashboard -> Pengaturan -> Profil/Role/Website/Backup/Sistem -> Save -> Back

### Tutor navigation map
- Login -> Tutor Dashboard
- Tutor Dashboard -> Pembelajaran -> Modul/Materi/Tugas/Quiz/Progress/Nilai/Sertifikat
- Tutor Dashboard -> Pembelajaran -> Tugas -> Submissions -> Grade -> Back ke Submissions -> Back ke Tugas
- Tutor Dashboard -> Kelas Saya (coming soon)
- Tutor Dashboard -> Ujian (coming soon)

### Siswa navigation map
- Login -> Siswa Dashboard
- Siswa Dashboard -> Pembelajaran -> Modul -> Detail Modul -> Complete -> Back ke Modul
- Siswa Dashboard -> Pembelajaran -> Tugas -> Submit -> Back ke Tugas
- Siswa Dashboard -> Pembelajaran -> Quiz -> Submit -> Back ke Quiz
- Siswa Dashboard -> Pembelajaran -> Progress/Nilai/Sertifikat
- Siswa Dashboard -> Ujian Online (coming soon)

## Validasi Konsistensi

Checklist terpenuhi:
- Konsistensi lintas role: pola submenu modul sudah seragam.
- Tidak ada menu aktif tanpa route: semua item aktif mengarah ke route terdaftar.
- Menu belum siap tidak menjadi dead-end: ditampilkan sebagai Coming Soon non-clickable.
- User flow jelas: dashboard -> module -> page -> action -> kembali ke list.

## File yang diubah pada implementasi sidebar
- resources/views/components/sidebar/admin.blade.php
- resources/views/components/sidebar/tutor.blade.php
- resources/views/components/sidebar/student.blade.php
