<?php

namespace App\Filament\Avatar;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class StaffAvatar implements AvatarProvider
{
    public function get(Model|Authenticatable $record): string
    {
        $initials = str(Filament::getNameForDefaultAvatar($record))->squish()->explode(' ')
            ->filter()->take(2)->map(fn (string $word) => mb_substr($word, 0, 1))->implode('');
        $label = e(mb_strtoupper($initials));
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><rect width="48" height="48" rx="24" fill="#591431"/><text x="24" y="30" text-anchor="middle" font-family="sans-serif" font-size="16" fill="#fff">'.$label.'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
