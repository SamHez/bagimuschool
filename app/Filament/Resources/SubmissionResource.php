<?php

namespace App\Filament\Resources;

use App\Enums\SubmissionKind;
use App\Models\Submission;
use App\Support\ReviewSchoolSubmission;
use App\Support\SubmissionFields;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class SubmissionResource extends SchoolResource
{
    protected static ?string $model = Submission::class;

    protected static SubmissionKind $kind;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function canGloballySearch(): bool
    {
        return static::canViewAny();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return static::$kind === SubmissionKind::Admission
            ? ['reference', 'name', 'pupil_name']
            : ['reference', 'name'];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('kind', static::$kind->value);
    }

    public static function reviewUrl(Submission $record): string
    {
        return static::getUrl('index', [
            'tableAction' => 'view',
            'tableActionRecord' => $record->getKey(),
        ], panel: 'admin');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getGlobalSearchResultUrl(Model $record): string
    {
        return static::reviewUrl($record);
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny() && $record->kind === static::$kind;
    }

    public static function canEdit(Model $record): bool
    {
        return static::canView($record);
    }

    public static function canDelete(Model $record): bool
    {
        return static::canView($record);
    }

    public static function infolist(Schema $schema): Schema
    {
        $statuses = static::$kind->statuses();
        $timezone = config('workflows.timezone');

        return $schema->components([
            Section::make('Submission')->columns(2)->columnSpanFull()->schema([
                TextEntry::make('reference')->copyable(),
                TextEntry::make('status')->badge()->formatStateUsing(fn (string $state) => $statuses[$state]),
                TextEntry::make('name')->label(match (static::$kind) {
                    SubmissionKind::Admission => 'Parent or guardian',
                    SubmissionKind::Recruitment => 'Applicant',
                    SubmissionKind::Enquiry => 'Contact name',
                }),
                TextEntry::make('phone'),
                TextEntry::make('email')->placeholder('—'),
                TextEntry::make('created_at')->label('Received')->dateTime('j M Y, H:i', timezone: $timezone),
                TextEntry::make('notified_at')->label('Staff notification sent')
                    ->dateTime('j M Y, H:i', timezone: $timezone)->placeholder('Not yet sent'),
                ...match (static::$kind) {
                    SubmissionKind::Admission => [
                        TextEntry::make('pupil_name')->label('Pupil'),
                        TextEntry::make('intake_label')->label('Intake'),
                        TextEntry::make('class_label')->label('Class'),
                    ],
                    SubmissionKind::Recruitment => [
                        TextEntry::make('vacancy_title')->label('Vacancy'),
                        TextEntry::make('cv')->label('CV')->state('Download PDF')
                            ->url(fn (Submission $record) => route('staff.cv', $record))
                            ->visible(fn (Submission $record): bool => filled($record->cv_path)),
                    ],
                    SubmissionKind::Enquiry => [
                        TextEntry::make('enquiry_type')->label('Enquiry type')->formatStateUsing(fn (string $state) => $state === 'visit' ? 'Visit' : 'General'),
                        TextEntry::make('message')->columnSpanFull()->extraAttributes(['class' => 'staff-enquiry-message']),
                    ],
                },
            ]),
            ...static::profileSections(),
            Section::make('Notes and status history')->columnSpanFull()->schema([
                RepeatableEntry::make('events')->hiddenLabel()->columns(2)->schema([
                    TextEntry::make('staffMember.name')->label('Recorded by')->placeholder('Online submission'),
                    TextEntry::make('created_at')->label('When')->dateTime('j M Y, H:i', timezone: $timezone),
                    TextEntry::make('from_status')->label('Previous status')->formatStateUsing(fn (string $state) => $statuses[$state])->placeholder('—'),
                    TextEntry::make('to_status')->label('New status')->formatStateUsing(fn (string $state) => $statuses[$state])->placeholder('—'),
                    TextEntry::make('note')->columnSpanFull()->hidden(fn ($state) => blank($state)),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        $statuses = static::$kind->statuses();
        $context = match (static::$kind) {
            SubmissionKind::Admission => [
                TextColumn::make('intake_label')->label('Intake')->visibleFrom('lg'),
                TextColumn::make('class_label')->label('Class')->visibleFrom('md'),
            ],
            SubmissionKind::Recruitment => [TextColumn::make('vacancy_title')->label('Vacancy')->visibleFrom('md')],
            SubmissionKind::Enquiry => [
                TextColumn::make('enquiry_type')->label('Type')->badge()->visibleFrom('md')
                    ->formatStateUsing(fn (string $state) => $state === 'visit' ? 'Visit' : 'General'),
            ],
        };
        $filters = match (static::$kind) {
            SubmissionKind::Admission => [
                static::contextFilter('intake_label', 'Intake'),
                static::contextFilter('class_label', 'Class'),
            ],
            SubmissionKind::Recruitment => [static::contextFilter('vacancy_title', 'Vacancy')],
            SubmissionKind::Enquiry => [SelectFilter::make('enquiry_type')->label('Enquiry type')->options(['general' => 'General', 'visit' => 'Visit'])],
        };

        return $table->columns([
            TextColumn::make('reference')->searchable(),
            TextColumn::make('name')->searchable(),
            ...$context,
            TextColumn::make('status')->badge()->formatStateUsing(fn (string $state) => $statuses[$state]),
            TextColumn::make('created_at')->label('Received')->dateTime('j M Y, H:i', timezone: config('workflows.timezone'))->sortable()->visibleFrom('md'),
        ])->filters([SelectFilter::make('status')->options($statuses), ...$filters])
            ->recordUrl(fn () => null)
            ->recordActions([
                Action::make('view')->label('View')->icon('heroicon-o-eye')->iconButton()->size('md')->color('gray')->tooltip('View')
                    ->authorize(fn (Submission $record): bool => static::canView($record))
                    ->schema(fn (Schema $schema): Schema => static::infolist($schema))
                    ->modalSubmitAction(false)
                    ->modalHeading(fn (Submission $record) => $record->kind->label().' · '.$record->reference)
                    ->modalWidth('4xl'),
                Action::make('edit')->label('Update status or notes')->icon('heroicon-o-pencil-square')
                    ->iconButton()->size('md')->color('gray')->tooltip('Update status or notes')
                    ->authorize(fn (Submission $record): bool => static::canEdit($record))
                    ->schema([
                        Select::make('status')->options($statuses)->in(array_keys($statuses))->required()
                            ->default(fn (Submission $record) => $record->status),
                        Textarea::make('note')->label('Internal note')->maxLength(2000),
                    ])
                    ->action(fn (Submission $record, array $data) => ReviewSchoolSubmission::record(
                        $record, $data['status'], $data['note'] ?? null,
                    ))->successNotificationTitle('Submission updated'),
                DeleteAction::make()->iconButton()->size('md')->color('gray')->tooltip('Delete')
                    ->modalDescription('Remove this submission from the staff queue. The school retains the record for its retention policy.'),
            ])->defaultSort('created_at', 'desc');
    }

    private static function profileSections(): array
    {
        $sections = [];

        foreach (SubmissionFields::sections(static::$kind) as $heading => $fields) {
            $entries = [];
            foreach ($fields as $name => $field) {
                $entries[] = TextEntry::make('profile.'.$name)->label($field[0])
                    ->placeholder('—')->columnSpan($field[1] === 'textarea' ? 'full' : 1);
            }

            $sections[] = Section::make($heading)->columns(2)->columnSpanFull()->schema($entries)
                ->visible(fn (Submission $record): bool => filled($record->profile));
        }

        return $sections;
    }

    private static function contextFilter(string $field, string $label): SelectFilter
    {
        return SelectFilter::make($field)->label($label)->options(
            fn () => static::getEloquentQuery()->whereNotNull($field)->distinct()->orderBy($field)->pluck($field, $field)->all(),
        );
    }
}
