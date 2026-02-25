<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;
use Illuminate\Support\Facades\Hash;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstNames = ['Ahmad', 'Muhammad', 'Abdul', 'Siti', 'Nur', 'Dewi', 'Budi', 'Rizki', 'Fajar', 'Indah', 'Citra', 'Bayu', 'Sandra', 'Rina', 'Doni', 'Maya', 'Hendra', 'Lisa', 'Joko', 'Sarah'];
        $lastNames = ['Santoso', 'Wijaya', 'Putra', 'Sari', 'Hidayat', 'Permata', 'Kusuma', 'Pratiwi', 'Nugroho', 'Fitriani', 'Hidayatullah', 'Rachmawati', 'Setiawan', 'Susanti', 'Firmansyah', 'Mulyani', 'Saputra', 'Kuswandari', 'Sutrisno', 'Anggraini'];
        
        $members = [];
        for ($i = 1; $i <= 50; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $namaLengkap = $firstName . ' ' . $lastName;
            $username = strtolower($firstName) . $i;
            $nisn = str_pad(rand(100000000, 999999999), 9, '0', STR_PAD_LEFT);
            
            $kelasOptions = ['X', 'XI', 'XII'];
            $jurusanOptions = ['IPA', 'IPS'];
            $kelas = $kelasOptions[array_rand($kelasOptions)];
            $jurusan = $jurusanOptions[array_rand($jurusanOptions)];
            $kelasDetail = $kelas . ' ' . $jurusan . ' ' . rand(1, 5);
            
            $members[] = [
                'nisn' => $nisn,
                'nama_lengkap' => $namaLengkap,
                'username' => $username,
                'password' => Hash::make('123456'),
                'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                'kelas' => $kelasDetail,
                'jurusan' => $jurusan,
                'no_telepon' => '08' . rand(100000000, 999999999),
                'email' => $username . '@email.com',
                'alamat' => 'Jl. Contoh No. ' . rand(1, 999),
                'status' => 'aktif',
                'tanggal_lahir' => date('Y-m-d', rand(strtotime('2004-01-01'), strtotime('2008-12-31')))
            ];
        }

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}
