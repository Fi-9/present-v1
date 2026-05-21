<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Pages\Page;

final class SchedulePlanner extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string | \UnitEnum | null $navigationGroup = 'Data Master';

    protected static ?int $navigationSort = 13;

    protected static ?string $slug = 'schedule-planner';

    protected string $view = 'filament.pages.schedule-planner';

    protected ?string $heading = 'Planner Jadwal';

    protected ?string $subheading = 'Dummy jadwal mapel untuk validasi layout pengelolaan akademik.';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'schedules' => SamsDashboardData::schedulePlanner(),
        ];
    }
}
