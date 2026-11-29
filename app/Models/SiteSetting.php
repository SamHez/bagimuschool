<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['phone', 'whatsapp', 'email', 'admissions_notice', 'privacy_notice', 'forms_enabled', 'registration_open'];

    protected function casts(): array
    {
        return ['forms_enabled' => 'boolean', 'registration_open' => 'boolean'];
    }
}
