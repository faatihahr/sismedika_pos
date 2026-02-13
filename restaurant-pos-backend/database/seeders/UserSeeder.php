<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'pelayan',
        ]);

        User::create([
            'name' => 'John Smith',
            'email' => 'john@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);
    }
}
