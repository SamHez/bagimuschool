<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\IntakeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageIntakes extends ManageRecords
{
    protected static string $resource = IntakeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
