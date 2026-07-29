<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'user:make-admin {email : The email address of the user}';
    protected $description = 'Assign the Administrator role to a user';

    public function handle(): int
    {
        $email = $this->argument('email');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return static::FAILURE;
        }

        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Administrator', 'description' => 'Administrative access', 'is_system' => true]
        );

        if ($user->hasRole('admin')) {
            $this->warn("User '{$email}' already has the Administrator role.");
            return static::SUCCESS;
        }

        $user->assignRole('admin');

        $this->info("Successfully assigned Administrator role to '{$email}'.");
        return static::SUCCESS;
    }
}
