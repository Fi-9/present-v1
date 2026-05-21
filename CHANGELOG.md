# CHANGELOG

Semua perubahan dan pembaruan penting pada proyek ini dicatat dalam file ini.

## [2026-05-21] - Simulasi Kamera Selfie Presensi

### Ditambahkan
- Menambahkan overlay simulasi antarmuka kamera smartphone (selfie) pada file `resources/views/mobile/present.blade.php`.
- Mengimplementasikan state Alpine.js (`showCamera` dan `capturing`) untuk menampilkan simulasi *viewfinder* kamera saat siswa menekan tombol "REQUEST CLOCK IN".
- Tombol jepret (capture) memicu efek *flash* (kilatan layar putih) lalu secara otomatis mengarahkan user kembali ke dashboard siswa setelah presensi selesai.

## [2026-05-21] - Membuat Halaman Peta Presensi (Present at School)

### Ditambahkan
- Menambahkan route baru `/app/student/present` pada file `routes/web.php` untuk menampilkan halaman khusus presensi dengan peta.
- Membuat file view baru `resources/views/mobile/present.blade.php` yang berisi desain *fullscreen map* terinspirasi dari gambar `present.jpg`. 
- Menyematkan peta (menggunakan iframe Google Maps dummy), kartu status "Clock In" & "Clock Out" mengambang di atas, dan panel bawah yang berisi informasi sekolah, status radius *realtime*, serta tombol besar "REQUEST CLOCK IN".

### Diubah
- Mengubah fungsi tombol **"Present at School"** pada modal di file `student-dashboard.blade.php`. Tombol tersebut kini akan mengarahkan (navigasi) user ke halaman `/app/student/present` saat di-klik, asalkan kondisinya sedang dalam radius (`inRadius = true`).

## [2026-05-21] - Validasi Radius GPS Presensi Mobile

### Ditambahkan & Diubah
- Mengimplementasikan state logika validasi radius dummy menggunakan Alpine.js (`inRadius`) pada file `student-dashboard.blade.php`.
- Merombak komponen lokasi menjadi tombol interaktif (bisa diklik untuk presentasi/simulasi perubahan status dalam dan luar radius).
- Mengubah warna tombol "Clock In" utama menjadi abu-abu pudar saat di luar radius, dan hijau saat di dalam radius.
- Memodifikasi *modal* pilihan presensi: Jika pengguna berada di luar radius, opsi **"Present at School"** akan terkunci (*disabled*), ikon menjadi gembok, dan memunculkan teks "Terkunci. Kamu berada di luar radius."

### File yang Diubah
- `resources/views/mobile/student-dashboard.blade.php`

## [2026-05-21] - Menambah Role Staff Sekolah

### Ditambahkan
- Menambahkan role **"Staff Sekolah"** pada halaman gateway awal PWA/Mobile (untuk presensi pegawai dan OB).
- Menggunakan ikon `briefcase` (heroicon) untuk merepresentasikan staff sekolah.
- Menambahkan konfigurasi warna (tone) `amber` baru pada komponen `role-gateway.blade.php`.
- Mengupdate array data dummy `roleGateway()` pada file `app/Support/Dashboard/SamsDashboardData.php`.

### File yang Diubah
- `resources/views/mobile/role-gateway.blade.php`: Menambahkan map kelas warna *amber* (`bg-amber-100 text-amber-800`) dan map ikon `briefcase`.
- `app/Support/Dashboard/SamsDashboardData.php`: Menyisipkan data role "Staff Sekolah" ke dalam fungsi penyedia data dummy.
