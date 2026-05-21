# PROJECT BUILD FASE

Di bawah ini adalah rincian peta jalan pengembangan aplikasi secara linier. Status pengerjaan dikunci rapat per fase.

| ID | Fase Pengembangan | Komponen Target | Status |
|---|-------------------|-----------------|--------|
| 0 | Bootstrap Proyek | Konfigurasi Dasar Laravel 13, Postgres, & Vibe Coding MD Files | **SELESAI** |
| 1 | Database & Eloquent Models | Sub-Task 1.1 selesai, integrasi database lanjutan ditunda sementara | PAUSED |
| 2 | Frontend Prototype & Dummy Data | Blade PWA siswa, dummy data terpusat, dan admin Filament preview | **AKTIF** |
| 3 | Admin Filament Management | Halaman pengelolaan dummy siswa, guru, kelas, jadwal, device, presensi | BERJALAN |
| 4 | Database Integration | Migrasi lanjutan, model, seeder idempotent, dan resource Filament final | BELUM |
| 5 | API Endpoint Client | Handshake Auth Perangkat & Validasi BSSID Wi-Fi | BELUM |
| 6 | Gateway WhatsApp Orang Tua | Webhook Real-time Trigger Notifikasi Presensi Siswa | BELUM |
| 7 | Deployment Production | Pipeline CI/CD Idempotent Otomatis via GitLab | BELUM |

---

## DETAIL SUB-TASK PAUSED: FASE 1 (DATABASE & ELOQUENT MODELS)
- [x] **Sub-Task 1.1:** Buat migrasi PostgreSQL tabel `users` dengan kustomisasi field status akademik dan kepegawaian.
- [ ] **Sub-Task 1.2:** Buat migrasi tabel `user_devices` untuk mekanisme *Device Binding* (Kunci 1 akun di 1 HP anti-fraud).
- [ ] **Sub-Task 1.3:** Bangun tabel data master akademik dasar: `academic_years`, `classes`, `subjects`, dan pivot `class_student`.
- [ ] **Sub-Task 1.4:** Desain skema manajemen waktu: tabel `schedules` untuk memetakan jadwal mengajar guru per mata pelajaran dan kelas.
- [ ] **Sub-Task 1.5:** Buat tabel transaksi presensi: `attendances` (rekap harian status) dan `attendance_logs` (log mentah payload Wi-Fi/NFC).
- [ ] **Sub-Task 1.6:** Implementasikan seluruh Eloquent Models dengan strict typing PHP 8.4 dan definisikan relasi antar model secara penuh.

---

## DETAIL SUB-TASK AKTIF: FASE 2 (FRONTEND PROTOTYPE & DUMMY DATA)
- [x] **Sub-Task 2.1:** Standarkan komponen UI `x-sams-*` di satu lokasi global Blade.
- [x] **Sub-Task 2.2:** Buat route `/app` sebagai role gateway mobile dummy.
- [x] **Sub-Task 2.3:** Buat route `/app/student` sebagai dashboard siswa mobile-first dengan dummy data.
- [x] **Sub-Task 2.4:** Pertahankan `/admin` sebagai Filament dashboard desktop dan tambah halaman dummy management.
- [x] **Sub-Task 2.5:** Jalankan verifikasi route, render preview, dan test suite.
