<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Quiz',
            'email' => 'admin@quiz.com',
            'password' => Hash::make('password123'),
            'total_score' => 0,
            'games_played' => 0
        ]);

        // Buat beberapa user dummy
        User::factory(5)->create();
    }
}