<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Hapus data yang ada sebelumnya (optional)
        DB::table('users')->truncate();

        // Data untuk admin
        DB::table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'phone' => '081234567890', // Ditambahkan
            'usia' => 35,
            'deskripsi' => 'Super admin sistem',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'photo_path' => null,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Data untuk 2 user biasa
        DB::table('users')->insert([
            [
                'name' => 'User Satu', // Diubah
                'email' => 'user1@example.com',
                'phone' => '081234567891', // Ditambahkan
                'usia' => 25,
                'deskripsi' => 'Pengguna biasa pertama',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'photo_path' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'User Dua', // Diubah
                'email' => 'user2@example.com',
                'phone' => '081234567892', // Ditambahkan
                'usia' => 28,
                'deskripsi' => 'Pengguna biasa kedua',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'photo_path' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Data untuk 2 konselor
        DB::table('users')->insert([
            [
                'name' => 'Konselor Satu', // Diubah
                'email' => 'konselor1@example.com',
                'phone' => '081234567893', // Ditambahkan
                'usia' => 40,
                'deskripsi' => 'Konselor profesional pertama',
                'password' => Hash::make('konselor123'),
                'role' => 'konselor',
                'photo_path' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Konselor Dua', // Diubah
                'email' => 'konselor2@example.com',
                'phone' => '081234567894', // Ditambahkan
                'usia' => 45,
                'deskripsi' => 'Konselor profesional kedua',
                'password' => Hash::make('konselor123'),
                'role' => 'konselor',
                'photo_path' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}