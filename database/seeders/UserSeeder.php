<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('Admin12'), // Bcrypt hash for Admin12
            'phone' => '1234567890',
            'country' => 'India',
            'address' => '123 Admin Street',
            'image' => null,
            'role' => 2, // Admin role
            'status' => 'active',
            'gender' => 'male',
            'last_login_at' => null,
        ]);

        // General user
        User::create([
            'name' => 'Rahul User',
            'email' => 'rahul@example.com',
            'password' => bcrypt('rahul123'), // Bcrypt hash for rahul123
            'phone' => '0987654321',
            'country' => 'India',
            'address' => '456 User Street',
            'image' => null,
            'role' => 1, // General user role
            'status' => 'active',
            'gender' => 'male',
            'last_login_at' => null,
        ]);
    }
}