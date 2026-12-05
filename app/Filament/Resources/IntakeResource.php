<?php

namespace App\Filament\Resources;

use App\Enums\StaffRole;
use App\Filament\Resources\Pages\ManageIntakes;
use App\Models\Intake;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class IntakeResource extends SchoolResource
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $model = Intake::class;

    protected static ?StaffRole $role = StaffRole::Admissions;

    protected static string|\UnitEnum|null $navigationGroup = 'Admissions';

    private const STATES = ['draft' => 'Draft', 'published' => 'Published', 'closed' => 'Closed'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('academic_year')->required()->maxLength(20),
            TextInput::make('term')->required()->maxLength(80),
            static::schoolDate('opens_at', 'Opens')->required(),
            static::schoolDate('closes_at', 'Closes')->after('opens_at')->required(),
            static::stage(self::STATES)->helperText('Published intakes are visible within the date window when at least one class is available.'),
        ]);
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record) && ! $record->classes()->exists();
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('academic_year')->sortable()->searchable(),
            TextColumn::make('term')->searchable(),
            TextColumn::make('classes_count')->counts('classes')->label('Classes'),
            TextColumn::make('state')->badge()->formatStateUsing(fn (string $state) => self::STATES[$state]),
            TextColumn::make('closes_at')->dateTime('j M Y, H:i', timezone: config('workflows.timezone'))->sortable(),
        ])->filters([SelectFilter::make('state')->options(self::STATES)])
            ->recordActions(static::rowActions())->defaultSort('closes_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ManageIntakes::route('/')];
    }
}
