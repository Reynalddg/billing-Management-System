<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
                'first_name' => 'Admin',
                'middle_name' => null,
                'last_name' => 'User',
                'suffix' => null,
                'contact_number' => '0000000000',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => 'Active'
            ]);
    }
}