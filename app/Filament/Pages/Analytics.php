<?php

namespace App\Filament\Pages;

use App\Filament\Resources\AdmissionResource;
use App\Support\SchoolActivity;
use Filament\Pages\Page;

class Analytics extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|\UnitEnum|null $navigationGroup = 'School website';

    protected static ?int $navigationSort = 100;

    protected string $view = 'filament.analytics';

    public static function canAccess(): bool
    {
        return AdmissionResource::canViewAny();
    }

    protected function getViewData(): array
    {
        return ['months' => SchoolActivity::monthlyAdmissions()];
    }
}
