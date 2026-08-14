<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::updateOrCreate(
            ['email' => 'algofiqi12@gmail.com'],
            [
                'name'     => 'Administrator',
                'email'    => 'algofiqi12@gmail.com',
                'password' => Hash::make('admin11'),
                'role'     => 'admin',
            ]
        );

        // Kasir default
        User::updateOrCreate(
            ['email' => 'kasir@coffeshop.com'],
            [
                'name'     => 'Kasir 1',
                'email'    => 'kasir@coffeshop.com',
                'password' => Hash::make('password'),
                'role'     => 'kasir',
            ]
        );

        // Kasir kedua
        User::updateOrCreate(
            ['email' => 'kasir2@coffeshop.com'],
            [
                'name'     => 'Kasir 2',
                'email'    => 'kasir2@coffeshop.com',
                'password' => Hash::make('password'),
                'role'     => 'kasir',
            ]
        );
    }
}
