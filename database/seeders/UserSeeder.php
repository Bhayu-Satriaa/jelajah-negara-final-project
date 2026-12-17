<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@jelajah.test'],
            ['name' => 'Admin Jelajah', 'password' => Hash::make('password')]
        );
        $admin->forceFill(['role' => 'admin'])->save();

        $user = User::firstOrCreate(
            ['email' => 'user@jelajah.test'],
            ['name' => 'Budi Traveller', 'password' => Hash::make('password')]
        );
        $user->forceFill(['role' => 'user'])->save();
    }
}
