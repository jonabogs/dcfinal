<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@smartshift.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $staffMembers = [
            ['name' => 'Alice Reyes',    'email' => 'alice@smartshift.com'],
            ['name' => 'Bob Santos',     'email' => 'bob@smartshift.com'],
            ['name' => 'Carlos Delos',   'email' => 'carlos@smartshift.com'],
            ['name' => 'Diana Cruz',     'email' => 'diana@smartshift.com'],
            ['name' => 'Ethan Villanueva', 'email' => 'ethan@smartshift.com'],
        ];

        foreach ($staffMembers as $staff) {
            User::create([
                'name'     => $staff['name'],
                'email'    => $staff['email'],
                'password' => Hash::make('password'),
                'role'     => 'staff',
            ]);
        }
    }
}
