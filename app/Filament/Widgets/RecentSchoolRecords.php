<?php

namespace App\Filament\Widgets;

use App\Enums\SubmissionKind;
use App\Support\SchoolActivity;
use Filament\Widgets\Widget;

class RecentSchoolRecords extends Widget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 2];

    protected string $view = 'filament.widgets.recent-school-records';

    public static function canView(): bool
    {
        return SchoolActivity::visibleKinds() !== [];
    }

    protected function getViewData(): array
    {
        $visible = SchoolActivity::visibleKinds();
        $displayed = array_filter([SubmissionKind::Enquiry, SubmissionKind::Admission, SubmissionKind::Recruitment],
            fn (SubmissionKind $kind): bool => in_array($kind, $visible, true));

        return ['queues' => array_map(fn (SubmissionKind $kind) => [
            'title' => match ($kind) {
                SubmissionKind::Admission => 'Recent Admissions',
                SubmissionKind::Enquiry => 'Recent Enquiries',
                SubmissionKind::Recruitment => 'Recent Teacher Applications',
            },
            'url' => $kind->resource()::getUrl(),
            'resource' => $kind->resource(),
            'records' => SchoolActivity::submissions([$kind])->latest()->limit(3)
                ->get(['id', 'reference', 'kind', 'name', 'class_label', 'vacancy_title', 'enquiry_type', 'created_at']),
        ], array_slice($displayed, 0, 2))];
    }
}
