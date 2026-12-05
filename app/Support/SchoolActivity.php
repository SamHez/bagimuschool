<?php

namespace App\Support;

use App\Enums\SubmissionKind;
use App\Models\Submission;
use Illuminate\Database\Eloquent\Builder;

class SchoolActivity
{
    public static function visibleKinds(): array
    {
        return array_values(array_filter(SubmissionKind::cases(), fn (SubmissionKind $kind) => $kind->resource()::canViewAny()));
    }

    public static function submissions(array $kinds): Builder
    {
        return Submission::query()->whereIn('kind', array_map(fn (SubmissionKind $kind) => $kind->value, $kinds));
    }

    public static function notificationQueue(): Builder
    {
        return static::submissions(static::visibleKinds())->where('status', 'received');
    }

    public static function unreadNotifications(int $userId): Builder
    {
        return static::notificationQueue()->whereNotExists(fn ($query) => $query
            ->from('submission_notification_reads')->where('user_id', $userId)
            ->whereColumn('submission_id', 'submissions.id'));
    }

    public static function monthlyAdmissions(): array
    {
        $month = now(config('workflows.timezone'))->startOfMonth()->toImmutable();

        return array_map(function (int $monthsAgo) use ($month): array {
            $start = $month->subMonthsNoOverflow($monthsAgo);
            $count = static::submissions([SubmissionKind::Admission])
                ->where('created_at', '>=', $start->utc())
                ->where('created_at', '<', $start->addMonthNoOverflow()->utc())
                ->count();

            return ['label' => $start->format('M Y'), 'count' => $count];
        }, range(5, 0));
    }
}
