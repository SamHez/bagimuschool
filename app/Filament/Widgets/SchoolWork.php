<?php

namespace App\Filament\Widgets;

use App\Enums\SubmissionKind;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\GalleryAlbumResource;
use App\Filament\Resources\IntakeResource;
use App\Filament\Resources\VacancyResource;
use App\Models\Submission;
use App\Models\Vacancy;
use App\Support\Site;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolWork extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $stats = [];
        $queues = [
            SubmissionKind::Admission->value => ['New admissions', 'academic-cap'],
            SubmissionKind::Recruitment->value => ['New teacher applications', 'identification'],
            SubmissionKind::Enquiry->value => ['New enquiries', 'chat-bubble-left-right'],
        ];

        foreach (SubmissionKind::cases() as $kind) {
            $resource = $kind->resource();
            if ($resource::canViewAny()) {
                $count = Submission::where('kind', $kind->value)->where('status', 'received')->count();
                [$label, $icon] = $queues[$kind->value];
                $stats[] = Stat::make($label, $count)->icon('heroicon-o-'.$icon)->url($resource::getUrl());
            }
        }

        if (IntakeResource::canViewAny()) {
            $stats[] = Stat::make('Open intakes', Site::openIntakes()->count())->icon('heroicon-o-calendar-days')->url(IntakeResource::getUrl());
        }

        if (count($stats) < 4 && VacancyResource::canViewAny()) {
            $stats[] = Stat::make('Open vacancies', Vacancy::open()->count())->icon('heroicon-o-briefcase')->url(VacancyResource::getUrl());
        }

        if ($stats === [] && ArticleResource::canViewAny()) {
            $stats[] = Stat::make('News drafts', ArticleResource::getEloquentQuery()->where('state', 'draft')->count())->icon('heroicon-o-newspaper')->url(ArticleResource::getUrl());
            $stats[] = Stat::make('Albums awaiting publication', GalleryAlbumResource::getEloquentQuery()->where(fn ($query) => $query
                ->where('state', 'draft')->orWhere('photos_approved', false))->count())->icon('heroicon-o-photo')->url(GalleryAlbumResource::getUrl());
        }

        return $stats;
    }
}
