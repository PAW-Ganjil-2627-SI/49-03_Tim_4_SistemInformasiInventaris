<?php

namespace Database\Seeders;

use App\Auth\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Gudang',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@gudang.com'],
            [
                'name' => 'Staff Gudang',
                'role' => User::ROLE_STAFF,
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'guest@gudang.com'],
            [
                'name' => 'Guest',
                'role' => User::ROLE_GUEST,
                'password' => Hash::make('password'),
            ]
        );
    }
}
