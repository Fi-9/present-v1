<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

final class SamsAttendanceTrendChart extends ChartWidget
{
    protected ?string $heading = 'Tren kehadiran mingguan';

    protected ?string $description = 'Simulasi pergerakan presensi siswa dan guru dalam 6 hari belajar.';

    protected int | string | array $columnSpan = 'full';

    protected string $color = 'warning';

    protected function getData(): array
    {
        return SamsDashboardData::weeklyAttendanceTrend();
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array | RawJs | null
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];
    }
}
