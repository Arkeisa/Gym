<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('form_answers');
        Schema::dropIfExists('form_submissions');
        Schema::dropIfExists('form_fields');
        Schema::dropIfExists('form_versions');
        Schema::dropIfExists('forms');
        Schema::dropIfExists('user_task_progress');
        Schema::dropIfExists('achievement_tasks');
        Schema::dropIfExists('user_achievements');
        Schema::dropIfExists('achievement_video');
        Schema::dropIfExists('achievement_package');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('leaderboard_snapshots');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('tag_video');
        Schema::dropIfExists('video_tags');

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Intentionally empty — this is a permanent removal migration.
        // Historical migrations remain for reference.
    }
};
