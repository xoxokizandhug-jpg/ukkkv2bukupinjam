<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultSettings = [
            [
                'key' => 'app_name',
                'value' => 'Perpustakaan SMA',
                'type' => 'text',
                'description' => 'Nama aplikasi'
            ],
            [
                'key' => 'app_description',
                'value' => 'Aplikasi perpustakaan digital untuk SMA',
                'type' => 'text',
                'description' => 'Deskripsi aplikasi'
            ],
            [
                'key' => 'max_loan_days',
                'value' => '7',
                'type' => 'integer',
                'description' => 'Maksimal hari peminjaman'
            ],
            [
                'key' => 'fine_per_day',
                'value' => '1000',
                'type' => 'integer',
                'description' => 'Denda per hari keterlambatan'
            ],
            [
                'key' => 'max_books',
                'value' => '3',
                'type' => 'integer',
                'description' => 'Maksimal buku per siswa'
            ]
        ];

        foreach ($defaultSettings as $setting) {
            Setting::create($setting);
        }
    }
}
