<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GalleryAlbum extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'images', 'photos_approved', 'state'];

    protected function casts(): array
    {
        return ['images' => 'array', 'photos_approved' => 'boolean'];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('state', 'published')->where('photos_approved', true);
    }
}
