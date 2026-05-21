<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Pages\Page;

final class AttendanceMonitor extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-signal';

    protected static string | \UnitEnum | null $navigationGroup = 'Monitoring';

    protected static ?int $navigationSort = 20;

    protected static ?string $slug = 'attendance-monitor';

    protected string $view = 'filament.pages.attendance-monitor';

    protected ?string $heading = 'Monitor Presensi';

    protected ?string $subheading = 'Simulasi aliran event presensi untuk menilai desain log operasional real-time.';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'events' => SamsDashboardData::attendanceEvents(),
        ];
    }
}
