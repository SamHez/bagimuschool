<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use App\Support\Turnstile;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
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
            Tabs::make('Settings')->extraAttributes(['class' => 'school-settings-tabs'])->vertical()->persistTabInQueryString()->columnSpanFull()->tabs([
                Tab::make('Contact')->icon('heroicon-o-phone')->schema([
                    TextInput::make('phone')->tel()->maxLength(40)->regex('/^\+?[0-9][0-9 ()-]{6,30}$/D'),
                    TextInput::make('email')->email()->maxLength(254),
                    TextInput::make('whatsapp')->label('WhatsApp (international digits)')->maxLength(16)->regex('/^\+?[1-9][0-9]{6,14}$/D'),
                    TextInput::make('address')->label('Street address')->maxLength(254),
                    TextInput::make('location')->label('Neighbourhood and district')->maxLength(254),
                    TextInput::make('map_query')->label('Google Maps search or coordinates')->maxLength(254)
                        ->helperText('A place name or latitude and longitude. Leave blank to search using the school name and location.'),
                ]),
                Tab::make('Admissions')->icon('heroicon-o-academic-cap')->schema([
                    TextInput::make('admissions_notice')->maxLength(255),
                    Toggle::make('registration_open')->label('Registration is ongoing')->helperText('Shows the admissions callout on public pages.'),
                ]),
                Tab::make('Privacy and forms')->icon('heroicon-o-shield-check')->schema([
                    Textarea::make('privacy_notice')->label('School-approved privacy notice')
                        ->requiredIf('forms_enabled', true)->maxLength(10000)->rows(8),
                    Toggle::make('forms_enabled')->label('Approve privacy notice and open online forms')->live()
                        ->helperText(Turnstile::required() && ! Turnstile::configured()
                            ? 'Configure the Turnstile keys on the server before opening online forms.'
                            : 'Enable only after the school approves the wording and is ready to accept submissions.'),
                ]),
                Tab::make('Mail')->icon('heroicon-o-envelope')->schema([
                    TextInput::make('admission_recipient')->label('Admissions recipient')->email()->maxLength(254)
                        ->helperText('Leave blank to use the admissions address configured on the server.'),
                    TextInput::make('recruitment_recipient')->label('Careers recipient')->email()->maxLength(254)
                        ->helperText('Leave blank to use the recruitment address configured on the server.'),
                    TextInput::make('enquiry_recipient')->label('Enquiries and visits recipient')->email()->maxLength(254)
                        ->helperText('Leave blank to use the enquiries address configured on the server.'),
                    Actions::make([
                        Action::make('mailLog')->label('Open Mail Log')->icon('heroicon-o-envelope-open')
                            ->url(fn (): string => WorkflowMailResource::getUrl()),
                    ])->columnSpanFull(),
                    TextInput::make('mail_transport')->label('Server mail transport')->placeholder(config('mail.default'))
                        ->disabled()->dehydrated(false)
                        ->helperText('SMTP credentials are managed on the server. Applicant confirmations are sent to the address entered in the application.'),
                ]),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSiteSettings::route('/')];
    }
}
