<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\TeacherApplicationResource;
use Filament\Resources\Pages\ListRecords;

class ListTeacherApplicationRecords extends ListRecords
{
    protected static ?string $title = 'Teacher Applications';

    protected static string $resource = TeacherApplicationResource::class;
}
