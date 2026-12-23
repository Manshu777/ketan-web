<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@ketangrover.test'],
            [
                'name' => 'Ketan Grover',
                'password' => 'password',
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@ketangrover.test'],
            [
                'name' => 'Content Editor',
                'password' => 'password',
                'role' => 'editor',
                'email_verified_at' => now(),
            ],
        );
    }
}
