<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'location', 'employment_type', 'duties', 'requirements', 'state', 'opens_at', 'closes_at',
    ];

    protected function casts(): array
    {
        return ['opens_at' => 'immutable_datetime', 'closes_at' => 'immutable_datetime'];
    }

    #[Scope]
    protected function open(Builder $query): void
    {
        $now = now();

        $query->where('state', 'published')->where('opens_at', '<=', $now)->where('closes_at', '>', $now);
    }
}
