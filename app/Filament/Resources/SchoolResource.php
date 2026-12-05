<?php

namespace App\Filament\Resources;

use App\Enums\StaffRole;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

abstract class SchoolResource extends Resource
{
    protected static ?StaffRole $role = null;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static string|UnitEnum|null $navigationGroup = 'School website';

    public static function canViewAny(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && ($user->is_admin || (static::$role !== null && $user->hasStaffAccess(static::$role)));
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function canGloballySearch(): bool
    {
        return false;
    }

    protected static function rowActions(): array
    {
        return [
            ViewAction::make()->iconButton()->size('md')->color('gray')->tooltip('View'),
            EditAction::make()->iconButton()->size('md')->color('gray')->tooltip('Edit'),
            DeleteAction::make()->iconButton()->size('md')->color('gray')->tooltip('Delete'),
        ];
    }

    protected static function stage(array $options): Select
    {
        return Select::make('state')->label('Publication status')->options($options)->in(array_keys($options))
            ->default('draft')->required()->native(false);
    }

    protected static function schoolDate(string $name, string $label): DateTimePicker
    {
        return DateTimePicker::make($name)->label($label.' (Kampala time)')
            ->timezone(config('workflows.timezone'))->seconds(false);
    }
}
