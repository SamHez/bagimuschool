<?php

namespace App\Support;

use Filament\Support\Assets\AssetManager;
use Filament\Support\Assets\Font;

class StaffAssetManager extends AssetManager
{
    public function getFonts(?array $packages = null): array
    {
        // Filament also registers its default font as a global asset.
        return array_values(array_filter(
            parent::getFonts($packages),
            fn (Font $font) => $font->getPackage() !== 'filament/filament' || $font->getId() !== 'inter',
        ));
    }
}
