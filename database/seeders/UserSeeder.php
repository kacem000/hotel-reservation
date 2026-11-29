<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@stayeasy.test'],
            [
                'name' => 'StayEasy Admin',
                'phone' => '20000000',
                'password' => 'Admin12345',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'client@stayeasy.test'],
            [
                'name' => 'Test Client',
                'phone' => '21000000',
                'password' => 'Client12345',
                'role' => 'customer',
            ]
        );
    }
}
