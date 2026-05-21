# PROJECT WORKFLOW & SESSION HISTORY

## 1. CORE ARCHITECTURE & MODEL RELATIONS
Skema database PostgreSQL dirancang untuk menyeimbangkan performa analitik relasional jadwal pelajaran dan fleksibilitas audit log absensi hardware:
- `users` (Roles: Admin, Guru, Staf, Siswa, Orang Tua) dikelola via Spatie Roles & Permissions.
- `user_devices` (Device Binding: dikunci per user menggunakan kombinasi BSSID Wi-Fi dan secure token perangkat).
- `academic_years` & `classes` & `subjects`.
- `schedules` (Relasi yang mengikat data Kelas, Guru, Mata Pelajaran, Hari, Jam Mulai, dan Jam Selesai).
- `attendances` (Tabel agregasi rekap harian berstatus: Hadir, Sakit, Izin, Alpha).
- `attendance_logs` (Raw data payload pelacakan: titik koordinat GPS, Router BSSID Wi-Fi, dan UID token kartu/HP NFC).

## 2. AI COMMAND INTERACTION PROTOCOLS
- **/lanjut:** Perintah instruksi agar AI membaca kelima file `.md` Shared Memory, menganalisis status terakhir repositori, melaporkan sub-task aktif dari `PROJECT-BUILD-FASE.md`, dan menunggu konfirmasi user sebelum menulis kode.
- **/update:** Dieksekusi di akhir sesi pengerjaan. AI akan merangkum berkas yang diubah, memperbarui status checkbox di berkas fase, dan menulis log kronologis baru di Session History teratas.

## 3. SESSION HISTORY (PERSISTENT MEMORY)
*AI wajib menulis entitas log baru di bagian PALING ATAS list (descending date format) untuk mencegah amnesia.*

### Sesi [2026-05-21] - Pivot Frontend-First Prototype
- **Apa yang dikerjakan:** Mengubah arah fase aktif dari backend-first menjadi frontend-first: Blade PWA untuk pengalaman mobile siswa, dummy data terpusat, dan Filament 5 untuk dashboard admin desktop.
- **Masalah & Solusi:** Integrasi database PostgreSQL/TimescaleDB ditunda agar UI/UX aplikasi bisa tervalidasi lebih dulu tanpa bergantung pada driver database lokal.
- **Next Step:** Implementasi route `/app`, dashboard siswa dummy `/app/student`, dan perluasan halaman admin Filament dummy sebelum kembali ke integrasi database.

### Sesi [2026-05-20] - Finalisasi Blueprint Shared Memory (Vibe Coding)
- **Apa yang dikerjakan:** Membuat struktur blueprint lengkap untuk 5 file `.md` Shared Memory sesuai standar Vibe Coding Best Practices v2.0 yang dikustomisasi untuk Tailwind CSS + Alpine.js.
- **Masalah & Solusi:** Menyesuaikan arsitektur frontend agar menggunakan Alpine.js sebagai partner visual Tailwind agar 100% kompatibel dengan komponen reaktif Filament 5.
- **Next Step:** Eksekusi Fase 1 - Inisialisasi Database Migration PostgreSQL untuk Core Auth & Device Binding.
