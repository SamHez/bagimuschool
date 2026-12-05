<?php

namespace App\Filament\Resources;

use App\Enums\SubmissionKind;
use App\Filament\Resources\Pages\ListWorkflowMail;
use App\Jobs\NotifySchool;
use App\Models\WorkflowMail;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;

class WorkflowMailResource extends SchoolResource
{
    protected static ?string $model = WorkflowMail::class;

    protected static ?string $slug = 'mail-log';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $modelLabel = 'Mail entry';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-envelope-open';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    private const STATUSES = ['queued' => 'Queued', 'retrying' => 'Retrying', 'accepted' => 'Transport accepted', 'failed' => 'Failed'];

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('reference')->searchable(),
            TextColumn::make('kind')->label('Workflow')->formatStateUsing(fn (string $state) => SubmissionKind::from($state)->label())->visibleFrom('md'),
            TextColumn::make('purpose')->formatStateUsing(fn (string $state) => ucfirst($state)),
            TextColumn::make('status')->badge()->formatStateUsing(fn (string $state) => self::STATUSES[$state])
                ->color(fn (string $state) => match ($state) {
                    'accepted' => 'success',
                    'retrying' => 'warning',
                    'failed' => 'danger',
                    default => 'gray',
                }),
            TextColumn::make('attempts')->visibleFrom('lg'),
            TextColumn::make('last_attempt_at')->label('Last attempted')->dateTime('j M Y, H:i', timezone: config('workflows.timezone'))->visibleFrom('md'),
        ])->filters([
            SelectFilter::make('status')->options(self::STATUSES),
            SelectFilter::make('purpose')->options(['staff' => 'Staff notification', 'applicant' => 'Applicant confirmation']),
        ])->recordActions([
            ViewAction::make()->iconButton()->size('md')->color('gray')->tooltip('View'),
            Action::make('retry')->label('Retry email')->icon('heroicon-o-arrow-path')->iconButton()->size('md')->color('gray')->tooltip('Retry email')
                ->visible(fn (WorkflowMail $record) => static::canViewAny() && $record->status === 'failed' && $record->submission_id !== null)
                ->requiresConfirmation()
                ->action(function (WorkflowMail $record): void {
                    abort_unless(static::canViewAny(), 403);

                    DB::transaction(function () use ($record): void {
                        $changed = WorkflowMail::whereKey($record->id)->where('status', 'failed')->whereNotNull('submission_id')
                            ->update(['status' => 'queued', 'failure' => null]);

                        if ($changed) {
                            Bus::dispatch(new NotifySchool($record->submission_id));
                        }
                    });
                }),
        ])->defaultSort('id', 'desc');
    }

    public static function infolist(Schema $schema): Schema
    {
        $timezone = config('workflows.timezone');

        return $schema->components([
            TextEntry::make('reference')->copyable(),
            TextEntry::make('kind')->label('Workflow')->formatStateUsing(fn (string $state) => SubmissionKind::from($state)->label()),
            TextEntry::make('purpose')->formatStateUsing(fn (string $state) => ucfirst($state)),
            TextEntry::make('recipient')->placeholder('Recipient not configured')->columnSpanFull(),
            TextEntry::make('status')->formatStateUsing(fn (string $state) => self::STATUSES[$state]),
            TextEntry::make('transport')->placeholder('Awaiting worker'),
            TextEntry::make('attempts'),
            TextEntry::make('created_at')->label('Queued')->dateTime('j M Y, H:i:s', timezone: $timezone),
            TextEntry::make('last_attempt_at')->dateTime('j M Y, H:i:s', timezone: $timezone)->placeholder('—'),
            TextEntry::make('accepted_at')->label('Accepted by transport')->dateTime('j M Y, H:i:s', timezone: $timezone)->placeholder('—'),
            TextEntry::make('failure')->placeholder('—')->columnSpanFull(),
        ])->columns(['default' => 1, 'sm' => 2]);
    }

    public static function getPages(): array
    {
        return ['index' => ListWorkflowMail::route('/')];
    }
}
