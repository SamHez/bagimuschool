<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard;

class StaffDashboard extends Dashboard
{
    public function getHeading(): ?string
    {
        return null;
    }

    public function getColumns(): array
    {
        return ['default' => 1, 'lg' => 3];
    }
}
