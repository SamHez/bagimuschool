<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AdmissionResource;
use App\Support\SchoolActivity;
use Filament\Widgets\ChartWidget;

class AdmissionsTrend extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Admissions Trend';

    protected ?string $description = 'Applications received over the last six months';

    protected ?string $maxHeight = '13rem';

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return AdmissionResource::canViewAny();
    }

    protected function getData(): array
    {
        abort_unless(static::canView(), 403);

        $months = SchoolActivity::monthlyAdmissions();

        return [
            'labels' => array_column($months, 'label'),
            'datasets' => [[
                'label' => 'Applications',
                'data' => array_column($months, 'count'),
                'borderColor' => '#901947',
                'backgroundColor' => '#90194719',
                'fill' => true,
                'tension' => .25,
            ]],
        ];
    }

    protected function getOptions(): array
    {
        return ['plugins' => ['legend' => ['display' => false]], 'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]]];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
