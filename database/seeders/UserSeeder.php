<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Admin default
        User::create([
            'nama' => 'Admin Green Forest',
            'email' => 'admin@greenforest.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 3 User default
        User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        User::create([
            'nama' => 'Siti Rahayu',
            'email' => 'siti@email.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        User::create([
            'nama' => 'Ahmad Rizki',
            'email' => 'ahmad@email.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
