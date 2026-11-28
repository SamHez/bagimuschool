<?php

namespace App\Jobs;

use App\Models\Submission;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class NotifySchool implements ShouldQueue
{
    use Queueable;

    public int $tries = 4;

    public int $timeout = 15;

    public array $backoff = [60, 300, 900];

    public function __construct(public int $submissionId)
    {
        $this->onConnection('database')->onQueue('school-mail')->beforeCommit();
    }

    public function handle(): void
    {
        $submission = Submission::find($this->submissionId);

        if ($submission === null || $submission->notified_at !== null) {
            return;
        }

        $target = config('workflows.recipients.'.$submission->kind->value);

        if (! filter_var($target, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Configure the staff notification address for '.$submission->kind->value.'.');
        }

        $resource = $submission->kind->resource();
        $url = $resource::getUrl('view', ['record' => $submission], panel: 'admin');
        $subject = $submission->kind->label().' · '.$submission->reference;
        Mail::raw(
            "A new item is waiting for staff review.\n\nReference: {$submission->reference}\nStaff sign-in: $url",
            fn (Message $message) => $message->to($target)->subject($subject),
        );

        $submission->forceFill(['notified_at' => now()])->save();
    }
}
