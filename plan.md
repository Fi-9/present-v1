# PROJECT DEVELOPMENT PLAN: SCHOOL ATTENDANCE & MANAGEMENT SYSTEM (SAMS)

## 1. Pivot Arah Pengembangan
Project resmi dipivot ke **Frontend-First Prototype**. Database lanjutan berhenti sementara setelah `Sub-Task 1.1`, supaya alur mobile siswa dan admin dashboard bisa divalidasi dulu dengan dummy data.

Arsitektur frontend:
- **Mobile role app:** Laravel Blade + Tailwind CSS v4 + Alpine.js.
- **Admin management:** Filament 5 desktop dashboard.
- **Data sementara:** Dummy data terpusat di support class, belum memakai database.
- **Database final:** PostgreSQL + TimescaleDB tetap menjadi target setelah UI stabil.

## 2. Roadmap Baru

### Fase 1: Database Foundation (Paused)
- [x] Migrasi tambahan field `users` untuk NISN, NIP, status akademik, dan status kepegawaian.
- [ ] Tabel `user_devices`.
- [ ] Tabel akademik: `academic_years`, `classes`, `subjects`, `class_student`.
- [ ] Tabel jadwal dan presensi.
- [ ] Eloquent models dan relasi final.

### Fase 2: Frontend Prototype & Dummy Data (Aktif)
- [ ] Standarkan komponen `x-sams-*` di global Blade components.
- [ ] Buat `/app` sebagai role gateway mobile.
- [ ] Buat `/app/student` sebagai dashboard siswa mobile-first.
- [ ] Siapkan dummy data profil, device, clock-in/out, menu, jadwal, dan aktivitas.
- [ ] Pastikan UI mobile aman di viewport sekitar 450px.

### Fase 3: Admin Filament Dummy Management
- [ ] Pertahankan `/admin` untuk admin dashboard.
- [ ] Tambahkan halaman dummy management siswa, guru, kelas, jadwal, device binding, dan presensi.
- [ ] Gunakan dummy data yang sama agar admin dan mobile terasa sinkron.

### Fase 4: Database Integration
- [ ] Lanjut migrasi incremental sesuai `PROJECT-RULE.md`.
- [ ] Buat model dan relasi strict typed.
- [ ] Buat seeder idempotent.
- [ ] Ubah dummy data menjadi query Eloquent dan Filament Resource.

## 3. Prinsip UI
- Terinspirasi pola Skul.id: mobile-first, role gateway jelas, action card, bottom navigation, dan visual ramah siswa.
- Tidak meniru brand/aset Skul.id.
- Admin tetap desktop-focused, padat, mudah discan, dan cocok untuk pengelolaan data massal.

## 4. Verifikasi Minimum
- `php artisan test` harus pass.
- `/app`, `/app/student`, `/admin`, `/admin/students`, dan `/admin/attendance-monitor` harus return `200`.
- Tidak menjalankan migrasi database lanjutan sebelum frontend dummy disetujui.
