<?php

namespace App\Filament\Resources;

use App\Enums\StaffRole;
use App\Filament\Resources\Pages\ManageAlbums;
use App\Models\GalleryAlbum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryAlbumResource extends SchoolResource
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static ?string $model = GalleryAlbum::class;

    protected static ?StaffRole $role = StaffRole::Editor;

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
            static::stage(self::STATES),
            Toggle::make('photos_approved')->label('All photos approved for public use')
                ->helperText('Publish only after the school has approved every photo in the album. Reconfirm the approval when adding or replacing photos.'),
            Repeater::make('images')->schema([
                FileUpload::make('file')->label('Photo')->disk('local')->directory('gallery')->visibility('private')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(3072)
                    ->preventFilePathTampering(allowFilePathUsing: fn (string $file, ?GalleryAlbum $record): bool => in_array($file, array_column($record?->images ?? [], 'file'), true))
                    ->getUploadedFileUsing(function (string $file, ?GalleryAlbum $record): ?array {
                        $index = array_search($file, array_column($record?->images ?? [], 'file'), true);
                        if ($index === false) {
                            return null;
                        }

                        $disk = Storage::disk('local');
                        if (! $disk->exists($file)) {
                            return null;
                        }

                        return [
                            'name' => basename($file),
                            'size' => $disk->size($file),
                            'type' => $disk->mimeType($file),
                            'url' => route('staff.gallery.image', ['album' => $record, 'index' => $index], absolute: false),
                        ];
                    })->required(),
                TextInput::make('alt')->label('Image description (alt text)')->required()->maxLength(180),
            ])->label('Album photos')->required()->minItems(1)->maxItems(30)->columnSpanFull(),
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
            TextColumn::make('photo_count')->label('Photos')->state(fn (GalleryAlbum $record): int => count($record->images ?? [])),
            TextColumn::make('state')->badge()->formatStateUsing(fn (string $state) => self::STATES[$state]),
            IconColumn::make('photos_approved')->boolean()->label('Approved'),
            TextColumn::make('updated_at')->since()->sortable(),
        ])->filters([SelectFilter::make('state')->options(self::STATES)])
            ->recordActions(static::rowActions())->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ManageAlbums::route('/')];
    }
}
