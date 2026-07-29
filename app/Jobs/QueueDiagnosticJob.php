<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class QueueDiagnosticJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(
        public string $uuid,
    ) {
    }

    public function handle(): void
    {
        Log::info('QueueDiagnosticJob processed', [
            'uuid' => $this->uuid,
            'queue' => $this->queue,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('QueueDiagnosticJob failed', [
            'uuid' => $this->uuid,
            'error' => $exception->getMessage(),
        ]);
    }
}
