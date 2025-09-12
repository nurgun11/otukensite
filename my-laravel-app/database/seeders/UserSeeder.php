<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Проверяем, существуют ли пользователи
        if (User::where('email', 'admin@example.com')->doesntExist()) {
            User::create([
                'name' => 'Администратор',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }

        if (User::where('email', 'author@example.com')->doesntExist()) {
            User::create([
                'name' => 'Автор блога',
                'email' => 'author@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }

        if (User::where('email', 'user@example.com')->doesntExist()) {
            User::create([
                'name' => 'Пользователь',
                'email' => 'user@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }
    }
}