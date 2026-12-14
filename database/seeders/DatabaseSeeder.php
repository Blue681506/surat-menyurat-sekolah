<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@esurat.local',
                'password' => 'admin123',
                'role' => 'admin',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Tata Usaha',
                'username' => 'tu1',
                'email' => 'tu@esurat.local',
                'password' => 'tu123',
                'role' => 'tu',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Kepala Sekolah',
                'username' => 'kepsek',
                'email' => 'kepsek@esurat.local',
                'password' => 'kepsek123',
                'role' => 'kepsek',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Guru Pertama',
                'username' => 'guru1',
                'email' => 'guru@esurat.local',
                'password' => 'guru123',
                'role' => 'guru',
                'status' => 'aktif',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                [
                    'nama' => $user['nama'],
                    'email' => $user['email'],
                    'password' => Hash::make($user['password']),
                    'role' => $user['role'],
                    'status' => $user['status'],
                ]
            );
        }
    }
}
