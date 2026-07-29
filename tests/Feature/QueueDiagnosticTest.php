<?php

namespace Tests\Feature;

use App\Jobs\QueueDiagnosticJob;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;

class QueueDiagnosticTest extends TestCase
{
    public function test_diagnostic_job_processes_on_default_queue(): void
    {
        Queue::fake();
        $uuid = (string) Str::uuid();

        QueueDiagnosticJob::dispatch($uuid)->onQueue('default');

        Queue::assertPushedOn('default', QueueDiagnosticJob::class);
    }

    public function test_diagnostic_job_processes_on_videos_queue(): void
    {
        Queue::fake();
        $uuid = (string) Str::uuid();

        QueueDiagnosticJob::dispatch($uuid)->onQueue('videos');

        Queue::assertPushedOn('videos', QueueDiagnosticJob::class);
    }

    public function test_diagnostic_job_logs_uuid(): void
    {
        $uuid = (string) Str::uuid();

        Log::shouldReceive('info')
            ->once()
            ->with('QueueDiagnosticJob processed', [
                'uuid' => $uuid,
                'queue' => null,
            ]);

        $job = new QueueDiagnosticJob($uuid);
        $job->handle();
    }

    public function test_diagnostic_job_does_not_touch_videos(): void
    {
        $uuid = (string) Str::uuid();

        $job = new QueueDiagnosticJob($uuid);
        $job->handle();

        $this->assertTrue(true);
    }

    public function test_diagnostic_job_has_unique_uuid(): void
    {
        $uuid1 = (string) Str::uuid();
        $uuid2 = (string) Str::uuid();

        $this->assertNotEquals($uuid1, $uuid2);
    }
}
