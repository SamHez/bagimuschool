<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiteSettingResource extends SchoolResource
{
    protected static ?string $model = SiteSetting::class;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('phone')->tel()->maxLength(40)->regex('/^\+?[0-9][0-9 ()-]{6,30}$/D'),
            TextInput::make('whatsapp')->label('WhatsApp (international digits)')->maxLength(16)->regex('/^\+?[1-9][0-9]{6,14}$/D'),
            TextInput::make('email')->email()->maxLength(254),
            TextInput::make('admissions_notice')->maxLength(255)->columnSpanFull(),
            Toggle::make('forms_enabled')->label('Approve privacy notice and open online forms')->live()
                ->helperText('Enable only after the school approves the wording and is ready to accept real submissions.')->columnSpanFull(),
            Textarea::make('privacy_notice')->label('School-approved privacy notice')
                ->requiredIf('forms_enabled', true)->maxLength(10000)->rows(8)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->label('Settings')->formatStateUsing(fn () => 'Public contact and online forms'),
            TextColumn::make('email'),
            IconColumn::make('forms_enabled')->label('Live collection enabled')->boolean(),
        ])->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSiteSettings::route('/')];
    }
}
