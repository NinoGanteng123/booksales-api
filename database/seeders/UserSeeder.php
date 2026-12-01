<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Booksales',
            'email' => 'admin@booksales.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Customer Booksales',
            'email' => 'customer@booksales.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
        ]);
    }
}
