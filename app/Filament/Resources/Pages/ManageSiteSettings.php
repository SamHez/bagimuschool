<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Resources\Pages\ManageRecords;

class ManageSiteSettings extends ManageRecords
{
    protected static string $resource = SiteSettingResource::class;
}
