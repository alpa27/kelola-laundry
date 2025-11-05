<?php

namespace Database\Seeders;

use Hash;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin Utama',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'id_outlet' => 1,
        ]);

        User::create([
            'name' => 'Kasir Utama',
            'username' => 'kasir',
            'email' => 'kasir@example.com',
            'password' => Hash::make('123456'),
            'role' => 'kasir',
            'id_outlet' => 1,
        ]);
        User::create([
            'name' => 'Owner Laundry',
            'username' => 'owner',
            'email' => 'owner@example.com',
            'password' => Hash::make('123456'),
            'role' => 'owner',
            'id_outlet' => null,
        ]);
    }
}
