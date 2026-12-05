<?php

namespace App\Filament\Resources;

use App\Enums\StaffRole;
use App\Filament\Resources\Pages\ManageIntakeClasses;
use App\Models\Intake;
use App\Models\IntakeClass;
use App\Models\Submission;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Unique;

class IntakeClassResource extends SchoolResource
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $model = IntakeClass::class;

    protected static ?StaffRole $role = StaffRole::Admissions;

    protected static string|\UnitEnum|null $navigationGroup = 'Admissions';

    public static function intakeOptions(): array
    {
        return Intake::query()->orderByDesc('opens_at')->get()->mapWithKeys(fn (Intake $intake) => [$intake->id => $intake->title()])->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('intake_id')->label('Intake')->options(static::intakeOptions())->searchable()->required()
                ->exists('intakes', 'id')->disabledOn('edit'),
            TextInput::make('name')->label('Class name')->required()->maxLength(100)
                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, Get $get, ?IntakeClass $record) => $rule->where('intake_id', $record?->intake_id ?? $get('intake_id'))),
            Toggle::make('available')->default(true),
        ]);
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record) && ! Submission::withTrashed()->where('intake_class_id', $record->getKey())->exists();
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('intake.term')->label('Term')->sortable(),
            TextColumn::make('intake.academic_year')->label('Academic year')->sortable(),
            IconColumn::make('available')->boolean(),
        ])->filters([
            SelectFilter::make('intake_id')->label('Intake')->options(static::intakeOptions()),
            TernaryFilter::make('available'),
        ])->recordActions(static::rowActions());
    }

    public static function getPages(): array
    {
        return ['index' => ManageIntakeClasses::route('/')];
    }
}
