<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Ruko Users
        User::create([
            'name' => 'Ahmad Ruko Manager',
            'email' => 'ruko@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'ruko',
            'ruko_name' => 'Ruko Makmur Sejahtera',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Siti Pemilik Ruko',
            'email' => 'ruko.bahagia@stock.com',
            'password' => Hash::make('password'),
            'role' => 'ruko',
            'ruko_name' => 'Ruko Bahagia',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Budi Manager Ruko',
            'email' => 'ruko.jaya@stock.com',
            'password' => Hash::make('password'),
            'role' => 'ruko',
            'ruko_name' => 'Ruko Jaya Abadi',
            'is_active' => true,
        ]);
    }
}