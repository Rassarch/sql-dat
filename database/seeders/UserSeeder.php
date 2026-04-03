<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@sekolah.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Petugas',
            'username' => 'petugas',
            'email' => 'petugas@sekolah.sch.id',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
        ]);

        User::create([
            'nama' => 'Peminjam',
            'username' => 'peminjam',
            'email' => 'peminjam@sekolah.sch.id',
            'password' => Hash::make('peminjam123'),
            'role' => 'peminjam',
        ]);
    }
}
