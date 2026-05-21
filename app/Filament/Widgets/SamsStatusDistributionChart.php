<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

final class SamsStatusDistributionChart extends ChartWidget
{
    protected ?string $heading = 'Distribusi status presensi';

    protected ?string $description = 'Snapshot komposisi status presensi harian siswa berbasis data dummy.';

    protected int | string | array $columnSpan = [
        'md' => 1,
        'xl' => 4,
    ];

    protected function getData(): array
    {
        return SamsDashboardData::attendanceStatusDistribution();
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array | RawJs | null
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'cutout' => '68%',
        ];
    }
}
