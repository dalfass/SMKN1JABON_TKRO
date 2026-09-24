<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_fasilitas' => 'Bengkel Mesin Otomotif',
                'deskripsi' => 'Dilengkapi engine stand motor bensin & diesel, dongkrak hidrolik, dan alat ukur mesin (dial gauge, micrometer, feeler gauge).',
                'jenis' => 'bengkel',
                'urutan' => 1,
            ],
            [
                'nama_fasilitas' => 'Bengkel Sasis & Pemindah Tenaga',
                'deskripsi' => 'Area praktik sistem rem, kopling, transmisi manual/otomatis, dan suspensi kendaraan.',
                'jenis' => 'bengkel',
                'urutan' => 2,
            ],
            [
                'nama_fasilitas' => 'Bengkel Kelistrikan Otomotif',
                'deskripsi' => 'Panel trainer kelistrikan bodi, sistem starter, pengisian, dan pengapian lengkap dengan multitester.',
                'jenis' => 'bengkel',
                'urutan' => 3,
            ],
            [
                'nama_fasilitas' => 'Laboratorium Kendaraan Injeksi (EFI)',
                'deskripsi' => 'Unit kendaraan sistem EFI, scan tool diagnostik, dan simulator sensor-aktuator.',
                'jenis' => 'laboratorium',
                'urutan' => 4,
            ],
            [
                'nama_fasilitas' => 'Ruang Alat & Toolman',
                'deskripsi' => 'Ruang penyimpanan peralatan tangan dan alat khusus (Special Service Tools) yang tertata sesuai standar 5R.',
                'jenis' => 'bengkel',
                'urutan' => 5,
            ],
            [
                'nama_fasilitas' => 'Ruang Teori & Multimedia',
                'deskripsi' => 'Ruang kelas dengan proyektor dan modul interaktif untuk pembelajaran teori kejuruan.',
                'jenis' => 'ruang teori',
                'urutan' => 6,
            ],
        ];

        foreach ($data as $item) {
            Fasilitas::updateOrCreate(['nama_fasilitas' => $item['nama_fasilitas']], $item);
        }
    }
}
