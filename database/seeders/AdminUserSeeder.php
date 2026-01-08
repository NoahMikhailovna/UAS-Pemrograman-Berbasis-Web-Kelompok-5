<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'managed_modules' => ['destinations', 'accommodations', 'culinary', 'packages', 'events', 'souvenirs', 'gallery'],
            ]
        );

        // Staff User
        User::updateOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Staff User',
                'password' => bcrypt('password'),
                'role' => 'staff',
                'managed_modules' => ['destinations', 'accommodations'],
            ]
        );

        // Public User (Guest)
        User::updateOrCreate(
            ['email' => 'guest@example.com'],
            [
                'name' => 'Public Guest',
                'password' => bcrypt('password'),
                'role' => 'public',
                'managed_modules' => [],
            ]
        );
    }
}
