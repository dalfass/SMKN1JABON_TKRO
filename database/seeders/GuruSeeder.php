<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Drs. Bambang Setiawan, M.Pd.',
                'jabatan' => 'Kepala Program Keahlian TKRO',
                'is_kaprog' => true,
                'urutan' => 1,
            ],
            [
                'nama' => 'Andi Prasetyo, S.Pd.',
                'jabatan' => 'Guru Produktif',
                'is_kaprog' => false,
                'urutan' => 2,
            ],
            [
                'nama' => 'Sri Wahyuni, S.T.',
                'jabatan' => 'Guru Produktif',
                'is_kaprog' => false,
                'urutan' => 3,
            ],
            [
                'nama' => 'Dedi Kurniawan, S.Pd.',
                'jabatan' => 'Guru Produktif',
                'is_kaprog' => false,
                'urutan' => 4,
            ],
            [
                'nama' => 'Rina Marlina, S.T.',
                'jabatan' => 'Instruktur Bengkel',
                'is_kaprog' => false,
                'urutan' => 5,
            ],
            [
                'nama' => 'Fajar Nugroho, S.Pd.',
                'jabatan' => 'Instruktur Bengkel',
                'is_kaprog' => false,
                'urutan' => 6,
            ],
        ];

        foreach ($data as $item) {
            Guru::updateOrCreate(['nama' => $item['nama']], $item);
        }
    }
}
