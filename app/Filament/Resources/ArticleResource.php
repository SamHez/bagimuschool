<?php

namespace App\Filament\Resources;

use App\Enums\StaffRole;
use App\Filament\Resources\Pages\ManageNews;
use App\Models\Article;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ArticleResource extends SchoolResource
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $model = Article::class;

    protected static ?StaffRole $role = StaffRole::Editor;

    protected static ?string $navigationLabel = 'News';

    private const STATES = ['draft' => 'Draft', 'published' => 'Published'];

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('preview_only', false);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(150),
            TextInput::make('slug')->label('URL slug')->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')->maxLength(160)->unique(ignoreRecord: true),
            TextInput::make('description')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('body')->required()->maxLength(25000)->rows(12)->columnSpanFull(),
            FileUpload::make('image')->label('Cover photo')->disk('local')->directory('news')->visibility('private')
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(3072)
                ->preventFilePathTampering()->previewable(false)
                ->afterStateUpdated(fn (Set $set) => $set('image_approved', false)),
            TextInput::make('image_alt')->label('Cover photo description (alt text)')->requiredWith('image')->maxLength(180),
            Toggle::make('image_approved')->label('Cover photo approved for public use')
                ->helperText('Confirm school approval each time you add or change the cover photo.'),
            static::stage(self::STATES)->live(),
            static::schoolDate('published_at', 'Publication date')->requiredIf('state', 'published'),
            static::schoolDate('event_at', 'Event date')->helperText('Leave blank for a news story.'),
        ]);
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->searchable(),
            TextColumn::make('state')->badge()->formatStateUsing(fn (string $state) => self::STATES[$state]),
            TextColumn::make('published_at')->dateTime('j M Y, H:i', timezone: config('workflows.timezone'))->sortable(),
        ])->filters([SelectFilter::make('state')->options(self::STATES)])
            ->recordActions(static::rowActions())->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ManageNews::route('/')];
    }
}
