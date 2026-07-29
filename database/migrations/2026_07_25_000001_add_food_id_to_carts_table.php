<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->unsignedBigInteger('food_id')->nullable()->after('userid');
        });

        DB::table('carts')->orderBy('id')->each(function ($cart) {
            $foodId = DB::table('food')->where('title', $cart->title)->value('id');
            DB::table('carts')->where('id', $cart->id)->update(['food_id' => $foodId]);
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->foreign('food_id')->references('id')->on('food')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropForeign(['food_id']);
            $table->dropColumn('food_id');
        });
    }
};
