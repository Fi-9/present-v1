<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

final class Dashboard extends BaseDashboard
{
    public function getTitle(): string | Htmlable
    {
        return 'Dashboard Operasional SAMS';
    }

    public function getHeading(): string | Htmlable
    {
        return 'Dashboard Operasional SAMS';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Prototype admin panel untuk memetakan kehadiran, kesehatan perangkat, dan ritme kelas aktif.';
    }

    /**
     * @return int | array<string, ?int>
     */
    public function getColumns(): int | array
    {
        return [
            'md' => 2,
            'xl' => 12,
        ];
    }
}
