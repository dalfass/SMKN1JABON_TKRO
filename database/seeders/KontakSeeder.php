<?php

namespace Database\Seeders;

use App\Models\Kontak;
use Illuminate\Database\Seeder;

class KontakSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['jenis' => 'whatsapp', 'label' => 'Admin Jurusan TKRO', 'value' => '6281234567890', 'icon' => 'whatsapp', 'urutan' => 1],
            ['jenis' => 'telepon', 'label' => 'Telepon Sekolah', 'value' => '(031) 555-0123', 'icon' => 'phone', 'urutan' => 2],
            ['jenis' => 'email', 'label' => 'Email Jurusan', 'value' => 'tkro@smknama.sch.id', 'icon' => 'email', 'urutan' => 3],
            ['jenis' => 'instagram', 'label' => '@tkro.smknama', 'value' => 'https://instagram.com/tkro.smknama', 'icon' => 'instagram', 'urutan' => 4],
            ['jenis' => 'youtube', 'label' => 'TKRO SMK Nama Channel', 'value' => 'https://youtube.com/@tkrosmknama', 'icon' => 'youtube', 'urutan' => 5],
            ['jenis' => 'alamat', 'label' => 'Alamat Bengkel TKRO', 'value' => 'Jl. Pendidikan Kejuruan No. 10, Surabaya, Jawa Timur', 'icon' => 'map-pin', 'urutan' => 6],
        ];

        foreach ($data as $item) {
            Kontak::updateOrCreate(['jenis' => $item['jenis'], 'label' => $item['label']], $item);
        }
    }
}
