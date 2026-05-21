<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Widgets\Widget;

final class SamsClassSnapshot extends Widget
{
    protected string $view = 'filament.widgets.sams-class-snapshot';

    protected int | string | array $columnSpan = 'full';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'classes' => SamsDashboardData::classSnapshots(),
        ];
    }
}
