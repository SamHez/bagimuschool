<?php

namespace App\Support;

use App\Models\Submission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ReviewSchoolSubmission
{
    public static function record(Submission $record, ?string $status, ?string $note): void
    {
        $note = filled($note) ? trim($note) : null;
        $id = $record->getKey();

        DB::transaction(function () use ($id, $status, $note): void {
            $submission = Submission::query()->lockForUpdate()->findOrFail($id);
            Gate::authorize('update', $submission);

            $previous = $submission->status;
            $changed = $status !== null && $previous !== $status;
            if ($status !== null && ! array_key_exists($status, $submission->kind->statuses())) {
                throw ValidationException::withMessages(['status' => 'Choose a valid status.']);
            }
            if (! $changed && $note === null) {
                throw ValidationException::withMessages(['note' => 'Choose a new status or enter a note.']);
            }

            if ($changed) {
                $submission->update(['status' => $status]);
            }
            $submission->events()->create([
                'user_id' => auth()->id(),
                'from_status' => $changed ? $previous : null,
                'to_status' => $changed ? $status : null,
                'note' => $note,
            ]);
        });
    }
}
