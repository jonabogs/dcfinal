<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['first_name' => 'Alice',  'last_name' => 'Reyes',      'email' => 'alice@smartshift.com',   'phone' => '09171234567', 'department' => 'Operations', 'position' => 'Supervisor',       'status' => 'active'],
            ['first_name' => 'Bob',    'last_name' => 'Santos',     'email' => 'bob@smartshift.com',     'phone' => '09182345678', 'department' => 'Operations', 'position' => 'Field Staff',      'status' => 'active'],
            ['first_name' => 'Carlos', 'last_name' => 'Delos',      'email' => 'carlos@smartshift.com',  'phone' => '09193456789', 'department' => 'IT',         'position' => 'Tech Support',     'status' => 'active'],
            ['first_name' => 'Diana',  'last_name' => 'Cruz',       'email' => 'diana@smartshift.com',   'phone' => '09204567890', 'department' => 'HR',         'position' => 'HR Coordinator',   'status' => 'active'],
            ['first_name' => 'Ethan',  'last_name' => 'Villanueva', 'email' => 'ethan@smartshift.com',   'phone' => '09215678901', 'department' => 'Finance',    'position' => 'Accountant',       'status' => 'active'],
            ['first_name' => 'Fiona',  'last_name' => 'Lim',        'email' => 'fiona@smartshift.com',   'phone' => '09226789012', 'department' => 'Operations', 'position' => 'Field Staff',      'status' => 'inactive'],
            ['first_name' => 'George', 'last_name' => 'Tan',        'email' => 'george@smartshift.com',  'phone' => '09237890123', 'department' => 'IT',         'position' => 'Developer',        'status' => 'active'],
        ];

        foreach ($data as $emp) {
            $user = User::where('email', $emp['email'])->first();
            Employee::create(array_merge($emp, ['user_id' => $user?->id]));
        }
    }
}
