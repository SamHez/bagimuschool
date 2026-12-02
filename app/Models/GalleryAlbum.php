<?php

namespace App\Models;

use App\Support\Site;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GalleryAlbum extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'images', 'photos_approved', 'state', 'preview_only', 'requires_site_photo_approval'];

    protected function casts(): array
    {
        return ['images' => 'array', 'photos_approved' => 'boolean', 'preview_only' => 'boolean'];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('state', 'published')->where('photos_approved', true)
            ->where('preview_only', false)
            ->when(! Site::canShowPupilPhotos(), fn (Builder $query) => $query->where('requires_site_photo_approval', false));
    }
}
