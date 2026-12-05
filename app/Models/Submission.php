<?php

namespace App\Models;

use App\Enums\SubmissionKind;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submission extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kind', 'reference', 'request_key', 'status', 'name', 'phone', 'email', 'intake_class_id',
        'intake_label', 'class_label', 'pupil_name', 'vacancy_id', 'vacancy_title', 'cv_path',
        'enquiry_type', 'message', 'privacy_notice', 'profile',
    ];

    protected $hidden = ['request_key', 'cv_path', 'privacy_notice', 'profile'];

    protected function casts(): array
    {
        return ['kind' => SubmissionKind::class, 'notified_at' => 'immutable_datetime', 'profile' => 'encrypted:array'];
    }

    public function selectedClass(): BelongsTo
    {
        return $this->belongsTo(IntakeClass::class, 'intake_class_id');
    }

    public function mailLog(): HasMany
    {
        return $this->hasMany(WorkflowMail::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(SubmissionEvent::class)->orderByDesc('id');
    }
}
