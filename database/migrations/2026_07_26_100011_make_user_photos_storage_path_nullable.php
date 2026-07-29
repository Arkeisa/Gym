<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
        if (Schema::hasTable('user_photos') && Schema::hasColumn('user_photos', 'storage_path')) {
            DB::statement('ALTER TABLE `user_photos` MODIFY COLUMN `storage_path` VARCHAR(255) NULL');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
        if (Schema::hasTable('user_photos') && Schema::hasColumn('user_photos', 'storage_path')) {
            DB::statement('ALTER TABLE `user_photos` MODIFY COLUMN `storage_path` VARCHAR(255) NOT NULL');
        }
    }
};
