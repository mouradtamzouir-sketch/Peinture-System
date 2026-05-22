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
            'name' => 'Admin',
            'email' => 'admi@gmail.com',
            'phone' => '0000000000',
            'password' => Hash::make('1234567'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }
}