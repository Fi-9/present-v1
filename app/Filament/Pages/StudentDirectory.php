<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Pages\Page;

final class StudentDirectory extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-academic-cap';

    protected static string | \UnitEnum | null $navigationGroup = 'Data Master';

    protected static ?int $navigationSort = 10;

    protected static ?string $slug = 'students';

    protected string $view = 'filament.pages.student-directory';

    protected ?string $heading = 'Direktori Siswa';

    protected ?string $subheading = 'Data dummy siswa untuk memvalidasi layout daftar, status device, dan persentase kehadiran.';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'students' => SamsDashboardData::students(),
        ];
    }
}
