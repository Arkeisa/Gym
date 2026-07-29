<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('athlete_name', 100)->nullable()->unique()->after('lastname');
            $table->index('athlete_name');
        });

        $users = DB::table('users')->whereNull('athlete_name')->get();
        foreach ($users as $user) {
            $slug = \Str::slug($user->name . '-' . $user->id);
            DB::table('users')->where('id', $user->id)->update(['athlete_name' => $slug]);
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['athlete_name']);
            $table->dropColumn('athlete_name');
        });
    }
};
