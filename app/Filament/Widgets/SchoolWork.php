<?php

namespace App\Filament\Widgets;

use App\Enums\SubmissionKind;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\GalleryAlbumResource;
use App\Filament\Resources\IntakeResource;
use App\Filament\Resources\VacancyResource;
use App\Models\Article;
use App\Models\GalleryAlbum;
use App\Models\Submission;
use App\Models\Vacancy;
use App\Support\Site;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolWork extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $stats = [];

        foreach (SubmissionKind::cases() as $kind) {
            $resource = $kind->resource();
            if ($resource::canViewAny()) {
                $count = Submission::where('kind', $kind->value)->where('status', 'received')->count();
                $stats[] = Stat::make('New '.$kind->label().'s', $count)->url($resource::getUrl());
            }
        }

        if (IntakeResource::canViewAny()) {
            $stats[] = Stat::make('Open intakes', Site::openIntakes()->count())->url(IntakeResource::getUrl());
        }

        if (VacancyResource::canViewAny()) {
            $stats[] = Stat::make('Open vacancies', Vacancy::open()->count())->url(VacancyResource::getUrl());
        }

        if (ArticleResource::canViewAny()) {
            $stats[] = Stat::make('News drafts', Article::where('state', 'draft')->count())->url(ArticleResource::getUrl());
            $stats[] = Stat::make('Albums awaiting publication', GalleryAlbum::where(fn ($query) => $query
                ->where('state', 'draft')->orWhere('photos_approved', false))->count())->url(GalleryAlbumResource::getUrl());
        }

        return $stats;
    }
}
