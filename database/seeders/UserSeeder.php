<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::truncate(); // kosongkan dulu tabel

        User::create([
            'name' => 'Kimid Dayo',
            'email' => 'kimid@example.com',
            'password' => Hash::make('password')
        ]);

        User::create([
            'name' => 'Ayu Lestari',
            'email' => 'ayu@example.com',
            'password' => Hash::make('password')
        ]);

        User::create([
            'name' => 'Rizal Maulana',
            'email' => 'rizal@example.com',
            'password' => Hash::make('password')
        ]);
    }
}
