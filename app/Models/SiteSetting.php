<?php

namespace App\Models;

use App\Enums\SubmissionKind;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['phone', 'whatsapp', 'email', 'admissions_notice', 'privacy_notice', 'forms_enabled', 'registration_open', 'address', 'location', 'map_query', 'admission_recipient', 'recruitment_recipient', 'enquiry_recipient'];

    public static function recipientFor(SubmissionKind $kind, ?self $settings): ?string
    {
        $address = $settings?->getAttribute($kind->value.'_recipient') ?: config('workflows.recipients.'.$kind->value);

        return filter_var($address, FILTER_VALIDATE_EMAIL) ? $address : null;
    }

    protected function casts(): array
    {
        return ['forms_enabled' => 'boolean', 'registration_open' => 'boolean'];
    }
}
