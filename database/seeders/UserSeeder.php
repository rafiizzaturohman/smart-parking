<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@parking.test'],
            [
                'name' => 'Admin Parking',
                'password' => Hash::make('password'),
            ]
        );

        // Operator (opsional)
        User::firstOrCreate(
            ['email' => 'operator@parking.test'],
            [
                'name' => 'Operator Parking',
                'password' => Hash::make('password'),
            ]
        );
    }
}
