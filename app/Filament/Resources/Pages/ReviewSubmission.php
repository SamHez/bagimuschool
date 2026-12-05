<?php

namespace App\Filament\Resources\Pages;

use App\Enums\SubmissionKind;
use App\Models\Submission;
use App\Support\ReviewSchoolSubmission;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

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
        ReviewSchoolSubmission::record($this->getRecord(), $status, $note);

        $this->getRecord()->refresh();
        Notification::make()->title('Submission updated')->success()->send();
    }
}
