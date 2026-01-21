<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateMyAccountSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun kamu
        User::create([
            'name' => 'Meigan', // Ganti dengan nama kamu
            'email' => 'meigan.account@gmail.com', // Ganti dengan email baru
            'password' => Hash::make('password123'), // Ganti password
            'total_score' => 0,
            'games_played' => 0
        ]);
        
        echo "Akun berhasil dibuat!\n";
        echo "Email: meigan.account@gmail.com\n";
        echo "Password: password123\n";
    }
}