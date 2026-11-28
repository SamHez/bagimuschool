<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\VacancyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageVacancies extends ManageRecords
{
    protected static string $resource = VacancyResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
