<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class QueueHealthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('jobs', function ($table) {
            $table->bigIncrements('id');
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('failed_jobs', function ($table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('failed_jobs');
        parent::tearDown();
    }

    public function test_health_command_succeeds_when_queue_empty(): void
    {
        $this->artisan('queue:health')
            ->expectsOutputToContain('Queue is healthy.')
            ->assertSuccessful();
    }

    public function test_health_command_reports_waiting_jobs(): void
    {
        $this->insertJob('videos');
        $this->insertJob('default');

        $this->artisan('queue:health')
            ->expectsOutputToContain('2')
            ->assertExitCode(1);
    }

    public function test_health_command_fails_on_failed_jobs(): void
    {
        DB::table('failed_jobs')->insert([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'connection' => 'database',
            'queue' => 'videos',
            'payload' => '{}',
            'exception' => 'Test exception',
            'failed_at' => now(),
        ]);

        $this->artisan('queue:health')
            ->expectsOutputToContain('1')
            ->assertExitCode(1);
    }

    public function test_health_command_with_queue_filter(): void
    {
        $this->insertJob('videos');
        $this->insertJob('default');

        $this->artisan('queue:health --queue=videos')
            ->expectsOutputToContain('1')
            ->assertExitCode(1);
    }

    public function test_health_command_shows_queue_distribution(): void
    {
        $this->insertJob('videos');
        $this->insertJob('videos');
        $this->insertJob('default');

        $this->artisan('queue:health')
            ->expectsOutputToContain('videos')
            ->expectsOutputToContain('default')
            ->assertExitCode(1);
    }

    private function insertJob(string $queue): void
    {
        DB::table('jobs')->insert([
            'queue' => $queue,
            'payload' => '{}',
            'attempts' => 0,
            'reserved_at' => null,
            'available_at' => time(),
            'created_at' => time(),
        ]);
    }
}
