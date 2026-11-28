<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntakeClass extends Model
{
    protected $fillable = ['intake_id', 'name', 'available'];

    protected function casts(): array
    {
        return ['available' => 'boolean'];
    }

    public function intake(): BelongsTo
    {
        return $this->belongsTo(Intake::class);
    }
}
