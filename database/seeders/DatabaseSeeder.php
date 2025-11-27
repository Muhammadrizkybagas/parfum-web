<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
            'role' => UserRole::ADMIN,
        ])->create();

        User::factory([
            'name' => 'Rizky Bagas',
            'email' => 'bagas@gmail.com',
            'password' => 'bagas123',
            'role' => UserRole::ADMIN,
        ])->create();
    }
}
