<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->job(new \App\Jobs\ExpireSubscriptions)->daily();
        $schedule->job(new \App\Jobs\RecalculateLeaderboards)->monthly();

        // Queue health check — runs every 5 minutes
        $schedule->command('queue:health')->everyFiveMinutes();

        // --- Shared-hosting cron-based worker fallback ---
        // Only enabled when QUEUE_CRON_FALLBACK=true in .env
        // Picks up one job per minute from the videos queue.
        // DISABLED by default — use the Windows Scheduled Task or Supervisor instead.
        if (config('queue.cron_fallback', false)) {
            $schedule->command('queue:work', [
                'connection' => 'database',
                '--stop-when-empty' => true,
                '--queue' => 'videos,default',
                '--tries' => config('queue.worker_tries', 3),
                '--timeout' => config('queue.worker_timeout', 3600),
            ])
                ->everyMinute()
                ->withoutOverlapping(5)
                ->runInBackground()
                ->appendOutputTo(storage_path('logs/queue-worker.log'));
        }
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
