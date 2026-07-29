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

        DB::statement('ALTER TABLE `order_items` MODIFY COLUMN `price` DECIMAL(12,2) NOT NULL');
        DB::statement('ALTER TABLE `order_items` MODIFY COLUMN `original_price` DECIMAL(12,2) NULL');

        DB::statement('ALTER TABLE `orders` MODIFY COLUMN `subtotal` DECIMAL(12,2) NULL');
        DB::statement('ALTER TABLE `orders` MODIFY COLUMN `discount_amount` DECIMAL(12,2) NULL DEFAULT 0');
        DB::statement('ALTER TABLE `orders` MODIFY COLUMN `delivery_cost` DECIMAL(12,2) NULL DEFAULT 0');
        DB::statement('ALTER TABLE `orders` MODIFY COLUMN `final_total` DECIMAL(12,2) NULL');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE `order_items` MODIFY COLUMN `price` VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE `order_items` MODIFY COLUMN `original_price` VARCHAR(255) NULL');

        DB::statement('ALTER TABLE `orders` MODIFY COLUMN `subtotal` VARCHAR(255) NULL');
        DB::statement('ALTER TABLE `orders` MODIFY COLUMN `discount_amount` VARCHAR(255) NULL DEFAULT 0');
        DB::statement('ALTER TABLE `orders` MODIFY COLUMN `delivery_cost` VARCHAR(255) NULL DEFAULT 0');
        DB::statement('ALTER TABLE `orders` MODIFY COLUMN `final_total` VARCHAR(255) NULL');
    }
};
