<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@atmi.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create additional admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@atmi.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create regular users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@atmi.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@atmi.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}
