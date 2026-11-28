<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Intake extends Model
{
    protected $fillable = ['academic_year', 'term', 'state', 'opens_at', 'closes_at'];

    protected function casts(): array
    {
        return ['opens_at' => 'immutable_datetime', 'closes_at' => 'immutable_datetime'];
    }

    public function classes(): HasMany
    {
        return $this->hasMany(IntakeClass::class);
    }

    public function title(): string
    {
        return "$this->term · $this->academic_year";
    }

    #[Scope]
    protected function open(Builder $query): void
    {
        $now = now();

        $query->where('state', 'published')->where('opens_at', '<=', $now)->where('closes_at', '>', $now);
    }
}
