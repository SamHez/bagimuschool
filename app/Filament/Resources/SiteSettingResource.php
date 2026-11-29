<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingResource extends SchoolResource
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = SiteSetting::class;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Public Contact Details')
                ->description('These details appear on the public site. Leave a field blank to use the site default.')
                ->icon('heroicon-o-phone')
                ->columns(2)
                ->schema([
                    TextInput::make('phone')->tel()->maxLength(40)->regex('/^\+?[0-9][0-9 ()-]{6,30}$/D'),
                    TextInput::make('whatsapp')->label('WhatsApp (international digits)')->maxLength(16)->regex('/^\+?[1-9][0-9]{6,14}$/D'),
                    TextInput::make('email')->email()->maxLength(254),
                ]),
            Section::make('Admissions')
                ->icon('heroicon-o-academic-cap')
                ->schema([
                    TextInput::make('admissions_notice')->maxLength(255),
                    Toggle::make('registration_open')->label('Registration is ongoing')->helperText('Shows the admissions callout on public pages.'),
                ]),
            Section::make('Privacy and Online Forms')
                ->icon('heroicon-o-shield-check')
                ->schema([
                    Textarea::make('privacy_notice')->label('School-approved privacy notice')
                        ->requiredIf('forms_enabled', true)->maxLength(10000)->rows(8),
                    Toggle::make('forms_enabled')->label('Approve privacy notice and open online forms')->live()
                        ->helperText('Enable only after the school approves the wording and is ready to accept real submissions.'),
                ]),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSiteSettings::route('/')];
    }
}
