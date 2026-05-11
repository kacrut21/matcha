<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'executive@matchaboy.local'],
            [
                'name' => 'Executive MatchaBoy',
                'password' => Hash::make('password123'),
                'role' => 'executive',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@matchaboy.local'],
            [
                'name' => 'Staff MatchaBoy',
                'password' => Hash::make('password123'),
                'role' => 'staff',
            ]
        );
    }
}
