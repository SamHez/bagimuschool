<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowMail extends Model
{
    protected $fillable = [
        'reference', 'kind', 'purpose', 'recipient', 'status', 'transport',
        'attempts', 'failure', 'last_attempt_at', 'accepted_at',
    ];

    protected function casts(): array
    {
        return ['recipient' => 'encrypted', 'last_attempt_at' => 'immutable_datetime', 'accepted_at' => 'immutable_datetime'];
    }
}
