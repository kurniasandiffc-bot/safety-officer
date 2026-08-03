<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "\n=====================================\n";
        echo "ADMIN USER SEEDER BERJALAN...\n";
        echo "=====================================\n";

        $users = [

            [
                'name' => 'Administrator',
                'email' => 'admin@usd.co.id',
                'password' => 'admin123',
                'role' => 'Administrator',
            ],

            [
                'name' => 'Kurnia Sandi',
                'email' => 'hse.1@usd.co.id',
                'password' => '12345678',
                'role' => 'Administrator',
            ],

            [
                'name' => 'Griffin Andre Suatan',
                'email' => 'pjo.1@usd.co.id',
                'password' => '12345678',
                'role' => 'Administrator',
            ],

            [
                'name' => 'Darius Yulian',
                'email' => 'leader.1@usd.co.id',
                'password' => '12345678',
                'role' => 'Administrator',
            ],

            [
                'name' => 'Revi Anwar',
                'email' => 'leader.2@usd.co.id',
                'password' => '12345678',
                'role' => 'Administrator',
            ],

        ];

        foreach ($users as $data) {

            $user = User::updateOrCreate(

                [
                    'email' => $data['email'],
                ],

                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                    'is_active' => true,
                ]

            );

            // Hapus role lama agar tidak dobel
            $user->syncRoles([]);

            // Assign role baru
            $user->assignRole($data['role']);

            echo "User {$user->email} berhasil dibuat/update\n";
        }

        echo "=====================================\n";
        echo "SELESAI MENJALANKAN ADMIN USER SEEDER\n";
        echo "=====================================\n";
    }
}