<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $removedSlugs = ['tenant-owner', 'coach', 'content-manager', 'support'];

        $roleMap = [
            'tenant-owner'    => 'admin',
            'coach'           => 'member',
            'content-manager' => 'member',
            'support'         => 'member',
        ];

        foreach ($removedSlugs as $oldSlug) {
            $newSlug = $roleMap[$oldSlug];
            $oldRole = DB::table('roles')->where('slug', $oldSlug)->first();
            $newRole = DB::table('roles')->where('slug', $newSlug)->first();

            if ($oldRole && $newRole) {
                $migratedUsers = DB::table('user_role')
                    ->where('role_id', $oldRole->id)
                    ->whereNotIn('user_id', function ($q) use ($newRole) {
                        $q->select('user_id')->from('user_role')->where('role_id', $newRole->id);
                    })
                    ->update(['role_id' => $newRole->id]);

                $this->command?->info("Migrated {$migratedUsers} users from '{$oldSlug}' to '{$newSlug}'.");
            }

            if ($oldRole) {
                DB::table('user_role')->where('role_id', $oldRole->id)->delete();
                DB::table('role_permission')->where('role_id', $oldRole->id)->delete();
                DB::table('roles')->where('id', $oldRole->id)->delete();
                $this->command?->info("Removed role '{$oldSlug}'.");
            }
        }
    }

    public function down(): void
    {
        $rolesToRestore = [
            ['name' => 'Tenant Owner', 'slug' => 'tenant-owner', 'description' => 'Gym owner access', 'is_system' => true],
            ['name' => 'Coach', 'slug' => 'coach', 'description' => 'Coach access', 'is_system' => true],
            ['name' => 'Content Manager', 'slug' => 'content-manager', 'description' => 'Content management access', 'is_system' => true],
            ['name' => 'Support', 'slug' => 'support', 'description' => 'Support staff access', 'is_system' => true],
        ];

        foreach ($rolesToRestore as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                array_merge($role, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }

    protected $command;
};
