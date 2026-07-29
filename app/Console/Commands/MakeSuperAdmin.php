<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class MakeSuperAdmin extends Command
{
    protected $signature = 'user:make-super-admin {email : The email address of the user}';
    protected $description = 'Assign the Super Administrator role to a user';

    public function handle(): int
    {
        $email = $this->argument('email');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("کاربری با ایمیل '{$email}' یافت نشد.");
            return static::FAILURE;
        }

        $superAdminRole = Role::firstOrCreate(
            ['slug' => 'super-admin'],
            ['name' => 'Super Administrator', 'description' => 'Full system access', 'is_system' => true]
        );

        if ($user->hasRole('super-admin')) {
            $this->warn("کاربر '{$email}' در حال حاضر نقش Super Administrator را دارد.");
            return static::SUCCESS;
        }

        $user->assignRole('super-admin');

        $this->info("نقش Super Administrator با موفقیت به '{$email}' اختصاص یافت.");
        return static::SUCCESS;
    }
}
