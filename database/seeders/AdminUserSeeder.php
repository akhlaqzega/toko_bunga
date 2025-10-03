<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // <-- Import model User
use Illuminate\Support\Facades\Hash; // <-- Import Hash

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat user dengan role 'admin'
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@tokobunga.com',
            'password' => Hash::make('password'), // Atur password default ke 'password'
            'role' => 'admin',

        ]);
    }
}
