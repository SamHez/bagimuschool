<?php

namespace App\Filament\Resources\Pages;

use App\Enums\SubmissionKind;
use App\Models\Submission;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

abstract class ReviewSubmission extends ViewRecord
{
    protected function getHeaderActions(): array
    {
        /** @var Submission $submission */
        $submission = $this->getRecord();
        $statuses = $submission->kind->statuses();

        return [
            Action::make('changeStatus')->schema([
                Select::make('status')->options($statuses)->in(array_keys($statuses))->required()->default($submission->status),
                Textarea::make('note')->label('Internal note (optional)')->maxLength(2000),
            ])->action(fn (array $data) => $this->recordEvent($data['status'], $data['note'] ?? null)),
            Action::make('addNote')->schema([
                Textarea::make('note')->label('Internal note')->required()->maxLength(2000),
            ])->action(fn (array $data) => $this->recordEvent(null, $data['note'])),
            Action::make('downloadCv')->label('Download CV')
                ->visible($submission->kind === SubmissionKind::Recruitment && filled($submission->cv_path))
                ->url(route('staff.cv', $submission)),
        ];
    }

    private function recordEvent(?string $status, ?string $note): void
    {
        $note = filled($note) ? trim($note) : null;
        $id = $this->getRecord()->getKey();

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

        $this->getRecord()->refresh();
        Notification::make()->title('Submission updated')->success()->send();
    }
}
