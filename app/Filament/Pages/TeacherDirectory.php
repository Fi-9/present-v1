<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Pages\Page;

final class TeacherDirectory extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user-group';

    protected static string | \UnitEnum | null $navigationGroup = 'Data Master';

    protected static ?int $navigationSort = 11;

    protected static ?string $slug = 'teachers';

    protected string $view = 'filament.pages.teacher-directory';

    protected ?string $heading = 'Direktori Guru & Staf';

    protected ?string $subheading = 'Gambaran awal untuk plotting guru, mata pelajaran, dan status operasional harian.';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'teachers' => SamsDashboardData::teachers(),
        ];
    }
}
