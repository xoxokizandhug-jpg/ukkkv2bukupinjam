<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'nama_lengkap' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'email' => 'admin@perpustakaan.sch.id',
            'role' => 'super_admin',
            'status' => 'aktif'
        ]);

        Admin::create([
            'nama_lengkap' => 'Petugas Perpustakaan',
            'username' => 'petugas',
            'password' => Hash::make('petugas123'),
            'email' => 'petugas@perpustakaan.sch.id',
            'role' => 'admin',
            'status' => 'aktif'
        ]);
    }
}
