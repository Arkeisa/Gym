<?php
namespace App\Services;

use App\Models\User;
use App\Models\Video;
use App\Models\WatchHistory;
use Carbon\Carbon;

class VideoProgressService
{
    public function updateProgress(User $user, Video $video, float $positionSeconds, float $totalWatchedSeconds): WatchHistory
    {
        $percentage = $video->duration_seconds > 0 ? min(100, ($totalWatchedSeconds / $video->duration_seconds) * 100) : 0;

        $history = WatchHistory::firstOrCreate(
            ['user_id' => $user->id, 'video_id' => $video->id],
            ['first_watched_at' => Carbon::now()]
        );

        $history->update([
            'last_position_seconds' => min($positionSeconds, $video->duration_seconds),
            'total_watched_seconds' => $totalWatchedSeconds,
            'highest_watched_percentage' => max($history->highest_watched_percentage, $percentage),
            'last_watched_at' => Carbon::now(),
            'playback_count' => $history->playback_count + 1,
        ]);

        if ($percentage >= (float)($video->minimum_completion_percentage ?? 80) && !$history->completed_at) {
            $history->update(['completed_at' => Carbon::now()]);
        }

        return $history->fresh();
    }

    public function markCompleted(User $user, Video $video): WatchHistory
    {
        $history = WatchHistory::firstOrCreate(
            ['user_id' => $user->id, 'video_id' => $video->id],
            ['first_watched_at' => Carbon::now()]
        );
        $history->update([
            'completed_at' => Carbon::now(),
            'highest_watched_percentage' => 100,
            'last_watched_at' => Carbon::now(),
        ]);
        return $history->fresh();
    }

    public function getResumePosition(User $user, Video $video): float
    {
        $history = WatchHistory::where('user_id', $user->id)->where('video_id', $video->id)->first();
        return $history ? (float) $history->last_position_seconds : 0;
    }
}
