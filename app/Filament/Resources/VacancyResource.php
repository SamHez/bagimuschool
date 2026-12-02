<?php

namespace App\Filament\Resources;

use App\Enums\StaffRole;
use App\Filament\Resources\Pages\ManageVacancies;
use App\Models\Submission;
use App\Models\Vacancy;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class VacancyResource extends SchoolResource
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $model = Vacancy::class;

    protected static ?StaffRole $role = StaffRole::Recruiter;

    protected static string|\UnitEnum|null $navigationGroup = 'Recruitment';

    private const STATES = ['draft' => 'Draft', 'published' => 'Published', 'closed' => 'Closed', 'archived' => 'Archived'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(150),
            TextInput::make('slug')->label('URL slug')->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')->maxLength(160)->unique(ignoreRecord: true),
            TextInput::make('description')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('location')->required()->maxLength(150),
            TextInput::make('employment_type')->required()->maxLength(40),
            Textarea::make('duties')->required()->maxLength(10000)->rows(5)->columnSpanFull(),
            Textarea::make('requirements')->required()->maxLength(10000)->rows(5)->columnSpanFull(),
            static::schoolDate('opens_at', 'Opens')->required(),
            static::schoolDate('closes_at', 'Application deadline')->required()->after('opens_at'),
            static::stage(self::STATES)->helperText('Published vacancies appear between the opening time and deadline.'),
        ]);
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record) && ! Submission::where('vacancy_id', $record->getKey())->exists();
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->searchable(),
            TextColumn::make('location'),
            TextColumn::make('state')->badge()->formatStateUsing(fn (string $state) => self::STATES[$state]),
            TextColumn::make('closes_at')->dateTime('j M Y, H:i', timezone: config('workflows.timezone'))->sortable(),
        ])->filters([SelectFilter::make('state')->options(self::STATES)])
            ->recordActions([EditAction::make(), DeleteAction::make()])->defaultSort('closes_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ManageVacancies::route('/')];
    }
}
