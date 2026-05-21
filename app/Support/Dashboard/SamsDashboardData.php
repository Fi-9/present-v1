<?php

declare(strict_types=1);

namespace App\Support\Dashboard;

final class SamsDashboardData
{
    /**
     * @return array<string, array<string, int|string|float>>
     */
    public static function overview(): array
    {
        return [
            'students' => [
                'value' => 482,
                'description' => '24 siswa baru tervalidasi minggu ini',
                'trend' => [420, 431, 438, 452, 460, 474, 482],
            ],
            'teachers' => [
                'value' => 38,
                'description' => '3 guru piket aktif hari ini',
                'trend' => [31, 32, 33, 35, 36, 37, 38],
            ],
            'attendance_rate' => [
                'value' => 93,
                'description' => 'Naik 4% dibanding pekan lalu',
                'trend' => [84, 86, 88, 90, 91, 92, 93],
            ],
            'late_reports' => [
                'value' => 17,
                'description' => 'Perlu follow-up wali kelas',
                'trend' => [25, 24, 23, 21, 19, 18, 17],
            ],
        ];
    }

    /**
     * @return array{labels: array<int, string>, datasets: array<int, array<string, mixed>>}
     */
    public static function weeklyAttendanceTrend(): array
    {
        return [
            'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
            'datasets' => [
                [
                    'label' => 'Siswa hadir',
                    'data' => [438, 445, 452, 449, 457, 462],
                    'borderColor' => '#d97706',
                    'backgroundColor' => 'rgba(217, 119, 6, 0.12)',
                    'tension' => 0.35,
                    'fill' => true,
                ],
                [
                    'label' => 'Guru hadir',
                    'data' => [31, 33, 34, 35, 36, 38],
                    'borderColor' => '#0f766e',
                    'backgroundColor' => 'rgba(15, 118, 110, 0.10)',
                    'tension' => 0.35,
                    'fill' => true,
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string|int>>
     */
    public static function classSnapshots(): array
    {
        return [
            [
                'class_name' => 'X-A',
                'homeroom_teacher' => 'Nadia Rahma, S.Pd',
                'active_subject' => 'Matematika',
                'present_count' => 31,
                'student_count' => 32,
                'room_status' => 'NFC aktif',
            ],
            [
                'class_name' => 'X-B',
                'homeroom_teacher' => 'Agus Pranoto, S.Pd',
                'active_subject' => 'Bahasa Indonesia',
                'present_count' => 29,
                'student_count' => 31,
                'room_status' => 'Wi-Fi tervalidasi',
            ],
            [
                'class_name' => 'XI-IPA 1',
                'homeroom_teacher' => 'Sinta Wibowo, M.Pd',
                'active_subject' => 'Fisika',
                'present_count' => 34,
                'student_count' => 36,
                'room_status' => 'Menunggu override guru',
            ],
            [
                'class_name' => 'XII-IPS 2',
                'homeroom_teacher' => 'Rizky Hidayat, S.Pd',
                'active_subject' => 'Ekonomi',
                'present_count' => 30,
                'student_count' => 30,
                'room_status' => 'Sinkron penuh',
            ],
        ];
    }

    /**
     * @return array{labels: array<int, string>, datasets: array<int, array<string, mixed>>}
     */
    public static function attendanceStatusDistribution(): array
    {
        return [
            'labels' => ['Hadir', 'Izin', 'Sakit', 'Alpha', 'Terlambat'],
            'datasets' => [
                [
                    'label' => 'Distribusi status',
                    'data' => [447, 11, 8, 6, 17],
                    'backgroundColor' => [
                        '#0f766e',
                        '#2563eb',
                        '#f59e0b',
                        '#dc2626',
                        '#7c3aed',
                    ],
                    'borderWidth' => 0,
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string|int>>
     */
    public static function attentionBoard(): array
    {
        return [
            [
                'label' => 'Perlu override guru',
                'value' => 5,
                'tone' => 'warning',
                'detail' => 'Absensi belum sinkron di 3 kelas dan 2 perangkat siswa.',
            ],
            [
                'label' => 'Koneksi perangkat bermasalah',
                'value' => 3,
                'tone' => 'danger',
                'detail' => 'Terjadi mismatch token pada 1 perangkat dan 2 timeout NFC.',
            ],
            [
                'label' => 'Laporan siap dikirim',
                'value' => 18,
                'tone' => 'success',
                'detail' => 'Notifikasi ke orang tua untuk presensi masuk siap diantrikan.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function upcomingSchedule(): array
    {
        return [
            [
                'time' => '07:00 - 08:30',
                'subject' => 'Matematika',
                'class_name' => 'X-A',
                'teacher' => 'Nadia Rahma, S.Pd',
            ],
            [
                'time' => '08:30 - 10:00',
                'subject' => 'Bahasa Indonesia',
                'class_name' => 'X-B',
                'teacher' => 'Agus Pranoto, S.Pd',
            ],
            [
                'time' => '10:15 - 11:45',
                'subject' => 'Fisika',
                'class_name' => 'XI-IPA 1',
                'teacher' => 'Sinta Wibowo, M.Pd',
            ],
            [
                'time' => '12:30 - 14:00',
                'subject' => 'Ekonomi',
                'class_name' => 'XII-IPS 2',
                'teacher' => 'Rizky Hidayat, S.Pd',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string|int>>
     */
    public static function students(): array
    {
        return [
            ['name' => 'Alya Putri Nabila', 'nisn' => '0098123411', 'class_name' => 'X-A', 'attendance' => 96, 'device' => 'Terkunci', 'guardian' => 'Ibu Rina'],
            ['name' => 'Fahri Maulana', 'nisn' => '0098123412', 'class_name' => 'X-A', 'attendance' => 88, 'device' => 'Pending', 'guardian' => 'Bapak Joko'],
            ['name' => 'Nadia Salsabila', 'nisn' => '0098123413', 'class_name' => 'X-B', 'attendance' => 94, 'device' => 'Terkunci', 'guardian' => 'Ibu Sinta'],
            ['name' => 'Raka Pratama', 'nisn' => '0098123414', 'class_name' => 'XI-IPA 1', 'attendance' => 91, 'device' => 'Terkunci', 'guardian' => 'Bapak Adi'],
            ['name' => 'Citra Maharani', 'nisn' => '0098123415', 'class_name' => 'XII-IPS 2', 'attendance' => 85, 'device' => 'Override', 'guardian' => 'Ibu Dewi'],
            ['name' => 'Bagas Saputra', 'nisn' => '0098123416', 'class_name' => 'XI-IPA 1', 'attendance' => 98, 'device' => 'Terkunci', 'guardian' => 'Bapak Hendra'],
        ];
    }

    /**
     * @return array<int, array<string, string|int>>
     */
    public static function teachers(): array
    {
        return [
            ['name' => 'Nadia Rahma, S.Pd', 'nip' => '198903122015042001', 'subject' => 'Matematika', 'homeroom' => 'X-A', 'status' => 'Aktif'],
            ['name' => 'Agus Pranoto, S.Pd', 'nip' => '198707212014021003', 'subject' => 'Bahasa Indonesia', 'homeroom' => 'X-B', 'status' => 'Aktif'],
            ['name' => 'Sinta Wibowo, M.Pd', 'nip' => '198511302013122002', 'subject' => 'Fisika', 'homeroom' => 'XI-IPA 1', 'status' => 'Piket'],
            ['name' => 'Rizky Hidayat, S.Pd', 'nip' => '198806172016011004', 'subject' => 'Ekonomi', 'homeroom' => 'XII-IPS 2', 'status' => 'Aktif'],
            ['name' => 'Lina Kartika, S.Kom', 'nip' => '199102102019032005', 'subject' => 'TIK', 'homeroom' => '-', 'status' => 'Pelatihan'],
        ];
    }

    /**
     * @return array<int, array<string, string|int>>
     */
    public static function classes(): array
    {
        return [
            ['name' => 'X-A', 'students' => 32, 'homeroom' => 'Nadia Rahma, S.Pd', 'wifi' => 'Lab-A-01', 'nfc' => 'NFC-XA-01'],
            ['name' => 'X-B', 'students' => 31, 'homeroom' => 'Agus Pranoto, S.Pd', 'wifi' => 'Lab-B-01', 'nfc' => 'NFC-XB-01'],
            ['name' => 'XI-IPA 1', 'students' => 36, 'homeroom' => 'Sinta Wibowo, M.Pd', 'wifi' => 'IPA1-AP', 'nfc' => 'NFC-XIIPA1'],
            ['name' => 'XII-IPS 2', 'students' => 30, 'homeroom' => 'Rizky Hidayat, S.Pd', 'wifi' => 'IPS2-AP', 'nfc' => 'NFC-XIIIPS2'],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function attendanceEvents(): array
    {
        return [
            ['time' => '06:58', 'actor' => 'Alya Putri Nabila', 'event' => 'Tap NFC masuk', 'source' => 'NFC-XA-01', 'status' => 'Hadir'],
            ['time' => '07:02', 'actor' => 'Fahri Maulana', 'event' => 'Validasi Wi-Fi', 'source' => 'Lab-A-01', 'status' => 'Terlambat'],
            ['time' => '07:08', 'actor' => 'Sinta Wibowo, M.Pd', 'event' => 'Override manual', 'source' => 'Portal Guru', 'status' => 'Izin'],
            ['time' => '07:15', 'actor' => 'Raka Pratama', 'event' => 'Tap NFC masuk', 'source' => 'NFC-XIIPA1', 'status' => 'Hadir'],
            ['time' => '07:18', 'actor' => 'Citra Maharani', 'event' => 'Token device mismatch', 'source' => 'Mobile App', 'status' => 'Perlu cek'],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function roleGateway(): array
    {
        return [
            ['label' => 'Sekolah', 'description' => 'Admin dan operator sekolah', 'href' => '/admin', 'tone' => 'cyan', 'icon' => 'building-library'],
            ['label' => 'Guru', 'description' => 'Portal mengajar dan jurnal kelas', 'href' => '/app/student', 'tone' => 'emerald', 'icon' => 'user-group'],
            ['label' => 'Staff Sekolah', 'description' => 'Presensi pegawai dan OB', 'href' => '/app/student', 'tone' => 'amber', 'icon' => 'briefcase'],
            ['label' => 'Orang Tua', 'description' => 'Pantau kabar presensi anak', 'href' => '/app/student', 'tone' => 'sky', 'icon' => 'heart'],
            ['label' => 'Siswa', 'description' => 'Presensi, jadwal, dan materi', 'href' => '/app/student', 'tone' => 'rose', 'icon' => 'academic-cap'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function studentMobileDashboard(): array
    {
        return [
            'profile' => [
                'name' => 'Alya Putri Nabila',
                'class_name' => 'X-A',
                'nisn' => '0098123411',
                'device_status' => 'Device Terikat',
                'attendance_status' => 'Belum Clock Out',
            ],
            'clock' => [
                'date' => 'Kamis, 21 Mei 2026',
                'clock_in' => '06:58',
                'clock_out' => '--:--',
                'location' => 'SMK Mustaqbal',
                'radius' => 'Dalam radius sekolah',
            ],
            'banner' => [
                'title' => 'Materi hari ini sudah siap',
                'subtitle' => 'Cek jadwal, presensi, dan catatan kelas dari satu layar.',
                'action' => 'Mulai belajar',
            ],
            'menus' => [
                ['label' => 'Presensi', 'icon' => 'finger-print', 'locked' => false],
                ['label' => 'Izin', 'icon' => 'document-text', 'locked' => false],
                ['label' => 'Histori', 'icon' => 'clock', 'locked' => false],
                ['label' => 'Jadwal', 'icon' => 'calendar-days', 'locked' => false],
                ['label' => 'Nilai', 'icon' => 'chart-bar', 'locked' => true],
                ['label' => 'Catatan', 'icon' => 'chat-bubble-left-right', 'locked' => true],
                ['label' => 'E-Rapor', 'icon' => 'book-open', 'locked' => true],
                ['label' => 'Materi', 'icon' => 'play-circle', 'locked' => false],
            ],
            'schedule' => [
                ['time' => '07:00', 'subject' => 'Matematika', 'teacher' => 'Nadia Rahma, S.Pd', 'status' => 'Berlangsung'],
                ['time' => '08:30', 'subject' => 'Bahasa Indonesia', 'teacher' => 'Agus Pranoto, S.Pd', 'status' => 'Berikutnya'],
                ['time' => '10:15', 'subject' => 'Fisika', 'teacher' => 'Sinta Wibowo, M.Pd', 'status' => 'Siang'],
            ],
            'history' => [
                ['time' => '06:58', 'label' => 'Clock In berhasil', 'detail' => 'NFC-XA-01 tervalidasi'],
                ['time' => '07:02', 'label' => 'Masuk kelas Matematika', 'detail' => 'Wi-Fi Lab-A-01 cocok'],
                ['time' => '12:30', 'label' => 'Menunggu Clock Out', 'detail' => 'Aktif setelah jam pulang'],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function deviceApprovals(): array
    {
        return [
            ['name' => 'Fahri Maulana', 'role' => 'Siswa X-A', 'device' => 'Android 14 / Redmi Note', 'request' => 'Ganti perangkat', 'status' => 'Menunggu'],
            ['name' => 'Citra Maharani', 'role' => 'Siswa XII-IPS 2', 'device' => 'iOS 18 / iPhone', 'request' => 'Reset UUID lama', 'status' => 'Perlu cek'],
            ['name' => 'Lina Kartika, S.Kom', 'role' => 'Staf TIK', 'device' => 'Android 13 / Samsung', 'request' => 'Binding ulang', 'status' => 'Disetujui'],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function schedulePlanner(): array
    {
        return [
            ['day' => 'Senin', 'time' => '07:00 - 08:30', 'class_name' => 'X-A', 'subject' => 'Matematika', 'teacher' => 'Nadia Rahma, S.Pd'],
            ['day' => 'Senin', 'time' => '08:30 - 10:00', 'class_name' => 'X-B', 'subject' => 'Bahasa Indonesia', 'teacher' => 'Agus Pranoto, S.Pd'],
            ['day' => 'Selasa', 'time' => '10:15 - 11:45', 'class_name' => 'XI-IPA 1', 'subject' => 'Fisika', 'teacher' => 'Sinta Wibowo, M.Pd'],
            ['day' => 'Rabu', 'time' => '12:30 - 14:00', 'class_name' => 'XII-IPS 2', 'subject' => 'Ekonomi', 'teacher' => 'Rizky Hidayat, S.Pd'],
        ];
    }
}
