<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

final class SamsOverviewStats extends StatsOverviewWidget
{
    protected int | string | array $columnSpan = 'full';

    protected ?string $heading = 'Ringkasan operasional hari ini';

    protected ?string $description = 'Masih memakai data dummy untuk memvalidasi arah dashboard admin SAMS.';

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $overview = SamsDashboardData::overview();

        return [
            Stat::make('Total Siswa', (string) $overview['students']['value'])
                ->description((string) $overview['students']['description'])
                ->descriptionIcon(Heroicon::ArrowTrendingUp)
                ->chart($overview['students']['trend'])
                ->color('warning'),
            Stat::make('Total Guru & Staf', (string) $overview['teachers']['value'])
                ->description((string) $overview['teachers']['description'])
                ->descriptionIcon(Heroicon::Users)
                ->chart($overview['teachers']['trend'])
                ->color('success'),
            Stat::make('Kehadiran Hari Ini', (string) $overview['attendance_rate']['value'] . '%')
                ->description((string) $overview['attendance_rate']['description'])
                ->descriptionIcon(Heroicon::CheckBadge)
                ->chart($overview['attendance_rate']['trend'])
                ->color('primary'),
            Stat::make('Laporan Terlambat', (string) $overview['late_reports']['value'])
                ->description((string) $overview['late_reports']['description'])
                ->descriptionIcon(Heroicon::ExclamationTriangle)
                ->chart($overview['late_reports']['trend'])
                ->color('danger'),
        ];
    }
}
