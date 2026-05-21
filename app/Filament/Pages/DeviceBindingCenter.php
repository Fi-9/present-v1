<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Support\Dashboard\SamsDashboardData;
use Filament\Pages\Page;

final class DeviceBindingCenter extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-device-phone-mobile';

    protected static string | \UnitEnum | null $navigationGroup = 'Monitoring';

    protected static ?int $navigationSort = 21;

    protected static ?string $slug = 'device-binding';

    protected string $view = 'filament.pages.device-binding-center';

    protected ?string $heading = 'Device Binding Control';

    protected ?string $subheading = 'Dummy approval center untuk permintaan ganti perangkat dan reset UUID.';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'devices' => SamsDashboardData::deviceApprovals(),
        ];
    }
}
