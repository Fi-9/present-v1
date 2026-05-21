<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Pages\Page;

final class ClassDirectory extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-building-library';

    protected static string | \UnitEnum | null $navigationGroup = 'Data Master';

    protected static ?int $navigationSort = 12;

    protected static ?string $slug = 'classes';

    protected string $view = 'filament.pages.class-directory';

    protected ?string $heading = 'Direktori Kelas';

    protected ?string $subheading = 'Preview struktur kelas beserta mapping wali kelas, Wi-Fi, dan tag NFC.';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'classes' => SamsDashboardData::classes(),
        ];
    }
}
