<?php

namespace App\Http\Controllers;

use App\Support\SchoolActivity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffNotificationController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'through' => ['required_without:unread', 'integer', 'min:1', 'prohibits:unread'],
            'unread' => ['required_without:through', 'integer', 'min:1'],
        ]);
        $user = $request->user();
        $queue = SchoolActivity::notificationQueue();
        $reads = DB::table('submission_notification_reads')->where('user_id', $user->id);

        if (isset($data['unread'])) {
            abort_unless((clone $queue)->whereKey($data['unread'])->exists(), 404);
            $reads->where('submission_id', $data['unread'])->delete();
        } else {
            SchoolActivity::unreadNotifications($user->id)
                ->where('id', '<=', $data['through'])
                ->chunkById(250, function ($submissions) use ($user): void {
                    DB::table('submission_notification_reads')->insertOrIgnore($submissions
                        ->map(fn ($submission) => ['user_id' => $user->id, 'submission_id' => $submission->id])->all());
                }, 'id');
        }

        return response()->json(['unread' => SchoolActivity::unreadNotifications($user->id)->count()]);
    }
}
