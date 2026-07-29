<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leaderboard_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('period_type');
            $table->date('period_start');
            $table->date('period_end');
            $table->string('scope');
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('points')->default(0);
            $table->integer('completed_tasks')->default(0);
            $table->integer('rank')->nullable();
            $table->decimal('tie_breaker', 12, 4)->default(0);
            $table->timestamp('calculated_at');
            $table->timestamps();

            $table->index(['period_type', 'scope', 'period_start', 'rank']);
            $table->index(['package_id', 'rank']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leaderboard_snapshots');
    }
};
