<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function hasUniqueIndex(string $table, string $column): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }
        $indexName = $table . '_' . $column . '_unique';
        $results = DB::select(
            "SHOW INDEX FROM `{$table}` WHERE Key_name = ? AND Non_unique = 0",
            [$indexName]
        );
        return count($results) > 0;
    }

    public function up(): void
    {
        $tables = ['packages', 'videos', 'video_categories', 'forms', 'achievements'];

        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) continue;
            if (!Schema::hasColumn($table, 'slug')) continue;

            $duplicates = DB::table($table)
                ->select('slug', DB::raw('COUNT(*) as cnt'))
                ->whereNotNull('slug')
                ->groupBy('slug')
                ->having('cnt', '>', 1)
                ->get();

            foreach ($duplicates as $dup) {
                $rows = DB::table($table)->where('slug', $dup->slug)->orderBy('id')->get();
                $counter = 1;
                foreach ($rows as $index => $row) {
                    if ($index > 0) {
                        DB::table($table)->where('id', $row->id)->update([
                            'slug' => $dup->slug . '-' . $counter++,
                        ]);
                    }
                }
            }

            if (!$this->hasUniqueIndex($table, 'slug')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->unique('slug');
                });
            }
        }
    }

    public function down(): void
    {
        $tables = ['packages', 'videos', 'video_categories', 'forms', 'achievements'];
        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) continue;
            if (!Schema::hasColumn($table, 'slug')) continue;

            if ($this->hasUniqueIndex($table, 'slug')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropUnique(['slug']);
                });
            }
        }
    }
};
