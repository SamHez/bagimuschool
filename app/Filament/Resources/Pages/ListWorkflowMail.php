<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\WorkflowMailResource;
use Filament\Resources\Pages\ManageRecords;

class ListWorkflowMail extends ManageRecords
{
    protected static string $resource = WorkflowMailResource::class;

    protected static ?string $title = 'Mail Log';
}
