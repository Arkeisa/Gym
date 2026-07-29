<?php

namespace App\Console\Commands;

use App\Models\Role;
use Illuminate\Console\Command;

class SeedRoles extends Command
{
    protected $signature = 'roles:seed';
    protected $description = 'Seed the system roles (super-admin, admin, member)';

    public function handle(): int
    {
        $roles = [
            ['name' => 'Super Administrator', 'slug' => 'super-admin', 'description' => 'Full system access', 'is_system' => true],
            ['name' => 'Administrator', 'slug' => 'admin', 'description' => 'Administrative access', 'is_system' => true],
            ['name' => 'Member', 'slug' => 'member', 'description' => 'Regular gym member', 'is_system' => true],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
            $this->info("Role '{$role['name']}' seeded.");
        }

        $this->info('All system roles have been seeded.');
        return static::SUCCESS;
    }
}
