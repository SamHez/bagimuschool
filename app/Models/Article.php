<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'body', 'state', 'published_at', 'event_at', 'image', 'image_alt', 'image_approved', 'preview_only'];

    protected function casts(): array
    {
        return ['published_at' => 'immutable_datetime', 'event_at' => 'immutable_datetime', 'image_approved' => 'boolean'];
    }

    public function hasPublicImage(): bool
    {
        return $this->image_approved && filled($this->image) && filled($this->image_alt);
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('state', 'published')->where('published_at', '<=', now())
            ->where('preview_only', false);
    }
}
