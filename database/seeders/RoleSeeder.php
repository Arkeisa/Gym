<?php
namespace Database\Seeders;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Administrator', 'slug' => 'super-admin', 'description' => 'Full system access', 'is_system' => true],
            ['name' => 'Administrator', 'slug' => 'admin', 'description' => 'Administrative access', 'is_system' => true],
            ['name' => 'Member', 'slug' => 'member', 'description' => 'Regular gym member', 'is_system' => true],
        ];
        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
