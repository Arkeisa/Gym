<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->unique()->constrained('tenants')->cascadeOnDelete();
            $table->string('name')->default('Default');
            $table->boolean('is_active')->default(true);
            $table->string('primary_color')->default('#f59e0b');
            $table->string('secondary_color')->default('#1f2937');
            $table->string('accent_color')->default('#f97316');
            $table->string('background_color')->default('#ffffff');
            $table->string('surface_color')->default('#f9fafb');
            $table->string('text_color')->default('#111827');
            $table->string('muted_color')->default('#6b7280');
            $table->string('heading_font')->default('system-ui');
            $table->string('body_font')->default('system-ui');
            $table->string('border_radius')->default('0.75rem');
            $table->string('button_style')->default('rounded');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
