<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Widgets\Widget;

final class SamsAttentionBoard extends Widget
{
    protected string $view = 'filament.widgets.sams-attention-board';

    protected int | string | array $columnSpan = [
        'md' => 1,
        'xl' => 8,
    ];

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'alerts' => SamsDashboardData::attentionBoard(),
            'schedules' => SamsDashboardData::upcomingSchedule(),
        ];
    }
}
