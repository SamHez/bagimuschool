<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\IntakeClassResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageIntakeClasses extends ManageRecords
{
    protected static string $resource = IntakeClassResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
