<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Components\Attributes\Unexposed;

class ManageSiteSettings extends EditRecord
{
    protected static string $resource = SiteSettingResource::class;

    protected static ?string $title = 'Site Settings';

    #[Unexposed]
    public function mount(int|string $record = 1): void
    {
        parent::mount(1);
    }

    protected function getFormActions(): array
    {
        return [$this->getSaveFormAction()->label('Save Settings')];
    }
}
