<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionEvent extends Model
{
    protected $fillable = ['user_id', 'from_status', 'to_status', 'note'];

    public function staffMember(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
