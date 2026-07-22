<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Administrator 1',
                'email' => 'admin1@kknweb.com',
                'password' => 'kkncikampekkota1020',
            ],
            [
                'name' => 'Administrator 2',
                'email' => 'admin2@kknweb.com',
                'password' => 'kkncikampekkota2030',
            ],
            [
                'name' => 'Administrator 3',
                'email' => 'admin3@kknweb.com',
                'password' => 'kkncikampekkota3040',
            ],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                [
                    'email' => $admin['email'],
                ],
                [
                    'name' => $admin['name'],
                    'email' => $admin['email'],
                    'password' => Hash::make($admin['password']),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}