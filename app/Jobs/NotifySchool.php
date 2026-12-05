<?php

namespace App\Jobs;

use App\Enums\SubmissionKind;
use App\Models\SiteSetting;
use App\Models\Submission;
use App\Models\WorkflowMail;
use App\Support\SubmissionFields;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Mail\Message;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class NotifySchool implements ShouldQueue
{
    use Queueable;

    public int $tries = 4;

    public int $timeout = 25;

    public array $backoff = [60, 300, 900];

    public function __construct(public int $submissionId)
    {
        $this->onConnection('database')->onQueue('school-mail')->beforeCommit();
    }

    public function middleware(): array
    {
        return [(new WithoutOverlapping('submission-mail-'.$this->submissionId))->releaseAfter(30)->expireAfter(60)];
    }

    public static function prepare(Submission $submission, ?SiteSetting $settings): void
    {
        $context = ['reference' => $submission->reference, 'kind' => $submission->kind->value];
        if ($submission->notified_at === null) {
            $submission->mailLog()->firstOrCreate(['purpose' => 'staff'], [
                ...$context, 'recipient' => SiteSetting::recipientFor($submission->kind, $settings),
            ]);
        }

        if ($submission->kind !== SubmissionKind::Enquiry && filter_var($submission->email, FILTER_VALIDATE_EMAIL)) {
            $submission->mailLog()->firstOrCreate(['purpose' => 'applicant'], [
                ...$context, 'recipient' => $submission->email,
            ]);
        }
    }

    public function handle(): void
    {
        $submission = Submission::find($this->submissionId);
        if ($submission === null) {
            return;
        }

        $settings = SiteSetting::find(1);
        static::prepare($submission, $settings);
        $failed = false;

        foreach ($submission->mailLog()->whereIn('status', ['queued', 'retrying'])->get() as $entry) {
            $entry->increment('attempts', 1, ['last_attempt_at' => now(), 'transport' => config('mail.default')]);
            $target = $entry->recipient;
            if ($entry->purpose === 'staff') {
                $target = SiteSetting::recipientFor($submission->kind, $settings);
                $entry->update(['recipient' => $target]);
            }

            try {
                if (! $target || (app()->isProduction() && config('mail.default') !== 'smtp')) {
                    $entry->update(['status' => 'retrying', 'failure' => $target ? 'SMTP is not configured' : 'Staff recipient is not configured']);
                    $failed = true;

                    continue;
                }

                $this->deliver($submission, $entry->purpose, $target, $settings);
            } catch (Throwable) {
                // Transport diagnostics can contain credentials or addresses. Persist a safe operational reason.
                $entry->update(['status' => 'retrying', 'failure' => 'Mail transport did not accept the message']);
                $failed = true;

                continue;
            }

            $entry->update(['status' => 'accepted', 'accepted_at' => now(), 'failure' => null]);
            if ($entry->purpose === 'staff') {
                $submission->forceFill(['notified_at' => now()])->save();
            }
        }

        if ($failed) {
            throw new RuntimeException('One or more school emails could not be sent. See the mail log.');
        }
    }

    public function failed(?Throwable $exception): void
    {
        WorkflowMail::where('submission_id', $this->submissionId)->whereIn('status', ['queued', 'retrying'])
            ->update(['status' => 'failed']);
    }

    private function deliver(Submission $submission, string $purpose, string $target, ?SiteSetting $settings): void
    {
        $subject = $submission->kind->label().' · '.$submission->reference;
        $replyTo = $settings?->email ?: config('site.email');

        if ($purpose === 'staff') {
            $resource = $submission->kind->resource();
            $url = $resource::reviewUrl($submission);
            $details = [
                'Reference' => $submission->reference,
                'Name' => $submission->name,
                'Phone' => $submission->phone,
                'Email' => $submission->email,
                ...match ($submission->kind) {
                    SubmissionKind::Admission => ['Intake' => $submission->intake_label, 'Class' => $submission->class_label],
                    SubmissionKind::Recruitment => ['Vacancy' => $submission->vacancy_title],
                    SubmissionKind::Enquiry => ['Type' => ucfirst($submission->enquiry_type ?? 'general'), 'Message' => $submission->message],
                },
            ];
            if ($submission->kind === SubmissionKind::Recruitment) {
                foreach (['qualifications', 'experience'] as $field) {
                    $details[SubmissionFields::fields($submission->kind)[$field][0]] = $submission->profile[$field] ?? null;
                }
            }
            $body = $submission->kind->label()." received.\n\n";
            foreach (array_filter($details, filled(...)) as $label => $value) {
                $body .= "$label: $value\n";
            }
            $body .= "\nView the full submission in Bagimu Admin: $url";
        } else {
            $subject = 'Application received · '.$submission->reference;
            $body = 'Thank you for applying to '.config('site.name').". We received your application and the school team will respond shortly.\n\nYour reference: {$submission->reference}\n\nYou can reply to this email if you need to follow up.";
        }

        Mail::raw($body, function (Message $message) use ($target, $subject, $purpose, $replyTo): void {
            $message->to($target)->subject($subject);
            if ($purpose === 'applicant' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                $message->replyTo($replyTo);
            }
        });
    }
}
