<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the default administrator (admin@example.com / password).
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => 'admin@example.com']);

        $admin->forceFill([
            'name' => 'Administrator',
            'password' => 'password',
            'is_admin' => true,
            'email_verified_at' => now(),
        ])->save();
    }
}
