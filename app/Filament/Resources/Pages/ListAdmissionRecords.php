<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\AdmissionResource;
use Filament\Resources\Pages\ListRecords;

class ListAdmissionRecords extends ListRecords
{
    protected static ?string $title = 'Admissions Applications';

    protected static string $resource = AdmissionResource::class;
}
