<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'student', 'email' => 'student@school.nl', 'password' => bcrypt('student'), 'role' => 'student'],
            ['name' => 'teacher', 'email' => 'teacher@school.nl', 'password' => bcrypt('teacher'), 'role' => 'teacher'],
            ['name' => 'admin', 'email' => 'admin@school.nl', 'password' => bcrypt('admin'), 'role' => 'admin'],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate([
                'email' => $data['email'],
            ], [
                'name' => $data['name'],
                'password' => $data['password'],
            ]);

            if (!$user->hasRole($data['role'])) {
                $user->assignRole($data['role']);
            }
        }
    }
}

