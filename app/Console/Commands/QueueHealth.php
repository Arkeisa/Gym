<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class QueueHealth extends Command
{
    protected $signature = 'queue:health
        {--queue= : Check a specific queue name (default: checks all)}
        {--threshold=60 : Minutes after which a job is considered stuck}';

    protected $description = 'Check the health of the queue system';

    public function handle(): int
    {
        $threshold = (int) $this->option('threshold');
        $queueFilter = $this->option('queue');

        $this->info('Queue Health Report');
        $this->newLine();

        // 1. Connection status
        $connection = config('queue.default');
        $this->line(" Connection:        <comment>{$connection}</comment>");

        // 2. Jobs waiting
        $waitingQuery = DB::table('jobs');
        if ($queueFilter) {
            $waitingQuery->where('queue', $queueFilter);
        }
        $waitingCount = $waitingQuery->count();
        $this->line(" Jobs waiting:       " . ($waitingCount > 0 ? "<error>{$waitingCount}</error>" : "<info>{$waitingCount}</info>"));

        // 3. Oldest waiting job
        $oldest = DB::table('jobs')
            ->when($queueFilter, fn($q) => $q->where('queue', $queueFilter))
            ->orderBy('created_at')
            ->first(['queue', 'created_at']);
        if ($oldest) {
            $createdAt = is_numeric($oldest->created_at)
                ? now()->timestamp - $oldest->created_at
                : now()->diffInMinutes($oldest->created_at) * 60;
            $minutes = max(1, (int) round($createdAt / 60));
            $this->line(" Oldest job:         queue=<comment>{$oldest->queue}</comment>, {$minutes}m ago");
        } else {
            $this->line(" Oldest job:         <info>none</info>");
        }

        // 4. Stuck jobs (older than threshold)
        $stuckQuery = DB::table('jobs')
            ->where('created_at', '<', now()->subMinutes($threshold));
        if ($queueFilter) {
            $stuckQuery->where('queue', $queueFilter);
        }
        $stuckCount = $stuckQuery->count();
        if ($stuckCount > 0) {
            $this->line(" Stuck jobs (>={$threshold}m): <error>{$stuckCount}</error>");
        } else {
            $this->line(" Stuck jobs (>={$threshold}m): <info>0</info>");
        }

        // 5. Failed jobs
        $failedCount = DB::table('failed_jobs')->count();
        $this->line(" Failed jobs:        " . ($failedCount > 0 ? "<error>{$failedCount}</error>" : "<info>{$failedCount}</info>"));

        // 6. Queue distribution
        $distribution = DB::table('jobs')
            ->select('queue', DB::raw('COUNT(*) as count'))
            ->groupBy('queue')
            ->orderBy('count', 'desc')
            ->get();
        if ($distribution->isNotEmpty()) {
            $this->newLine();
            $this->line(' Jobs by queue:');
            foreach ($distribution as $row) {
                $this->line("   {$row->queue}: {$row->count}");
            }
        }

        // 7. Retry after config
        $retryAfter = config('queue.connections.database.retry_after');
        $this->newLine();
        $this->line(" retry_after:        <comment>{$retryAfter}s</comment>");
        $this->line(" worker timeout:     <comment>" . config('queue.worker_timeout', 3600) . "s</comment>");

        $this->newLine();

        // Determine exit code
        $hasProblems = $stuckCount > 0 || $failedCount > 0;
        $exitCode = $hasProblems ? self::FAILURE : self::SUCCESS;

        if ($hasProblems) {
            $this->warn('Queue has issues that need attention.');
            if ($stuckCount > 0) {
                $this->line('  - Stuck jobs: Restart the worker or release them manually.');
            }
            if ($failedCount > 0) {
                $this->line('  - Failed jobs: Investigate with `php artisan queue:failed`.');
            }
        } else {
            $this->info('Queue is healthy.');
        }

        return $exitCode;
    }
}
