<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\EnquiryResource;
use Filament\Resources\Pages\ListRecords;

class ListEnquiryRecords extends ListRecords
{
    protected static ?string $title = 'Enquiries';

    protected static string $resource = EnquiryResource::class;
}
