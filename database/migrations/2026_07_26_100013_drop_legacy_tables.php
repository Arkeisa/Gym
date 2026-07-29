<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $isMysql = DB::getDriverName() === 'mysql';
        if ($isMysql) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }

        $legacyTables = ['carts', 'food', 'c_o_f_e_s', 'doctors'];

        foreach ($legacyTables as $table) {
            if (Schema::hasTable($table)) {
                Schema::dropIfExists($table);
            }
        }

        if ($isMysql) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('food')) {
            Schema::create('food', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('details');
                $table->string('price');
                $table->string('image');
                $table->string('category');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('userid');
                $table->string('title');
                $table->text('details')->nullable();
                $table->string('price');
                $table->string('image');
                $table->integer('quantity')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('c_o_f_e_s')) {
            Schema::create('c_o_f_e_s', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->longText('detail')->nullable();
                $table->string('price')->nullable();
                $table->string('image')->nullable();
                $table->string('category')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('doctors')) {
            Schema::create('doctors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone');
                $table->text('details');
                $table->timestamps();
            });
        }
    }
};
