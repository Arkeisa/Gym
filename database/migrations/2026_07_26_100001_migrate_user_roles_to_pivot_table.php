<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $roles = [
            ['name' => 'Super Administrator', 'slug' => 'super-admin', 'description' => 'Full system access', 'is_system' => true],
            ['name' => 'Administrator', 'slug' => 'admin', 'description' => 'Administrative access', 'is_system' => true],
            ['name' => 'Tenant Owner', 'slug' => 'tenant-owner', 'description' => 'Gym owner access', 'is_system' => true],
            ['name' => 'Coach', 'slug' => 'coach', 'description' => 'Coach access', 'is_system' => true],
            ['name' => 'Content Manager', 'slug' => 'content-manager', 'description' => 'Content management access', 'is_system' => true],
            ['name' => 'Support', 'slug' => 'support', 'description' => 'Support staff access', 'is_system' => true],
            ['name' => 'Member', 'slug' => 'member', 'description' => 'Regular gym member', 'is_system' => true],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                array_merge($role, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $adminRoleId = DB::table('roles')->where('slug', 'admin')->value('id');
        $memberRoleId = DB::table('roles')->where('slug', 'member')->value('id');

        $adminUsers = DB::table('users')->where('role', 'admin')->pluck('id');
        foreach ($adminUsers as $userId) {
            DB::table('user_role')->updateOrInsert(
                ['user_id' => $userId, 'role_id' => $adminRoleId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $memberUsers = DB::table('users')->where('role', 'user')->orWhereNull('role')->pluck('id');
        foreach ($memberUsers as $userId) {
            DB::table('user_role')->updateOrInsert(
                ['user_id' => $userId, 'role_id' => $memberRoleId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        DB::table('user_role')->delete();
        DB::table('roles')->whereIn('slug', [
            'super-admin', 'admin', 'tenant-owner', 'coach', 'content-manager', 'support', 'member'
        ])->delete();
    }
};
