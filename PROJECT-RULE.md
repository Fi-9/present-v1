# PROJECT RULE: SCHOOL ATTENDANCE & MANAGEMENT SYSTEM (SAMS)

## 1. PROJECT IDENTITY & TECH STACK
- **Project Name:** School Attendance & Management System (SAMS)
- **Backend Framework:** Laravel 13 (PHP 8.4+)
- **Database Engine:** PostgreSQL + TimescaleDB Extension (Self-hosted via Docker)
- **Database Optimization:** Tabel `attendance_logs` dikonfigurasi sebagai Hypertables berbasis waktu untuk efisiensi query analitik dan kompresi data.
- **Admin Panel & Portals:** Filament 5 (Multi-panel: Admin, Portal Guru, Portal Siswa)
- **UI & Frontend:** Tailwind CSS + Alpine.js
- **Client Side:** PWA / Flutter Wrapper (NFC UID & Wi-Fi AP BSSID)

## 2. CODING & ARCHITECTURAL STANDARDS
- **Strict Typing:** Seluruh custom classes, controllers, service layers, dan models wajib mendeklarasikan `declare(strict_types=1);` di baris pertama kode.
- **Form Request Validation:** Jangan pernah melakukan validasi request langsung di dalam Controller atau Filament Resource. Gunakan dedicated Form Requests atau native Filament schema validation.
- **Eloquent Optimization:** Selalu definisikan return type secara eksplisit pada relasi Eloquent (contoh: `public function devices(): HasMany`). Hindari isu N+1 dengan memanfaatkan eager loading secara bijak.
- **Tailwind & UI Unity:** Semua custom blade views wajib dibangun menggunakan utility classes dari Tailwind CSS. Animasi interaktif wajib menggunakan direktif Alpine.js `x-transition` agar selaras dengan Filament.

## 3. ABSOLUTE CONSTRAINTS FOR AI (MANDATORY VERIFICATIONS)
- **No Data Destructive Actions:** JANGAN PERNAH menjalankan atau menulis script perintah `php artisan migrate:fresh` atau `db:wipe` pada environment production/deployment untuk menghindari hilangnya riwayat audit absensi sekolah.
- **No Block Code Obliteration:** Jangan menghapus atau memotong blok kode yang sudah ada saat melakukan refactoring kecuali ada instruksi eksplisit dari user.
- **Idempotent Seeders Only:** Semua database seeder wajib bersifat idempotent. Gunakan `updateOrCreate` atau `updateOrInsert` sehingga aman dijalankan berulang kali saat proses deployment/staging.
- **Database Schema Integrity:** Selalu gunakan `Schema::create` untuk inisialisasi tabel baru pada berkas migrasi baru. Jangan pernah mengubah file migrasi lama yang sudah dicommit ke repository.
- **Context Preservation:** Selalu periksa berkas `PROJECT-BUILD-FASE.md` sebelum menulis kode untuk memastikan batasan fase yang sedang dikerjakan. Jangan melompat ke fitur fase berikutnya.
