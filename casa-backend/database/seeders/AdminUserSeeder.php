<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@thecasahome.ma'],
            [
                'name' => 'Admin Casa Home',
                'email' => 'admin@thecasahome.ma',
                'password' => Hash::make('Admin@2024!'),
                'email_verified_at' => now(),
            ]
        );
    }
}
