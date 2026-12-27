<?php

namespace Database\Seeders;

use App\Models\Profesi;
use Illuminate\Database\Seeder;

class ProfesiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_profesi' => 'Mekanik Kendaraan Ringan', 'deskripsi' => 'Bekerja di bengkel resmi/umum melakukan servis dan perbaikan kendaraan.', 'icon' => 'wrench', 'urutan' => 1],
            ['nama_profesi' => 'Service Advisor', 'deskripsi' => 'Menjembatani kebutuhan pelanggan dengan tim teknis bengkel.', 'icon' => 'clipboard', 'urutan' => 2],
            ['nama_profesi' => 'Teknisi Kelistrikan Otomotif', 'deskripsi' => 'Spesialis diagnosa dan perbaikan sistem kelistrikan kendaraan.', 'icon' => 'zap', 'urutan' => 3],
            ['nama_profesi' => 'Quality Control Otomotif', 'deskripsi' => 'Memastikan standar kualitas perakitan dan perbaikan kendaraan di industri.', 'icon' => 'check', 'urutan' => 4],
            ['nama_profesi' => 'Wirausaha Bengkel', 'deskripsi' => 'Membuka usaha bengkel mandiri setelah menguasai kompetensi produktif.', 'icon' => 'shopping-bag', 'urutan' => 5],
            ['nama_profesi' => 'Operator Alat Berat/Industri Otomotif', 'deskripsi' => 'Bekerja di industri manufaktur dan perakitan otomotif.', 'icon' => 'grid', 'urutan' => 6],
        ];

        foreach ($data as $item) {
            Profesi::updateOrCreate(['nama_profesi' => $item['nama_profesi']], $item);
        }
    }
}
