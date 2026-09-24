<?php

namespace Database\Seeders;

use App\Models\GaleriKegiatan;
use Illuminate\Database\Seeder;

class GaleriKegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'judul' => 'Juara 2 Lomba Kompetensi Siswa (LKS) Tingkat Kabupaten',
                'deskripsi' => 'Tim TKRO berhasil meraih juara 2 pada cabang lomba Light Vehicle Technology tingkat kabupaten.',
                'urutan' => 1,
            ],
            [
                'judul' => 'Praktik Kerja Lapangan di Bengkel Resmi',
                'deskripsi' => 'Siswa kelas XII menjalani PKL selama 6 bulan di bengkel resmi mitra sekolah.',
                'urutan' => 2,
            ],
            [
                'judul' => 'Kunjungan Industri ke Pabrik Perakitan Kendaraan',
                'deskripsi' => 'Kegiatan kunjungan industri untuk mengenalkan siswa pada proses produksi otomotif skala pabrik.',
                'urutan' => 3,
            ],
            [
                'judul' => 'Pelatihan Sertifikasi Kompetensi bersama LSP',
                'deskripsi' => 'Siswa tingkat akhir mengikuti uji sertifikasi kompetensi bekerja sama dengan Lembaga Sertifikasi Profesi.',
                'urutan' => 4,
            ],
        ];

        foreach ($data as $item) {
            GaleriKegiatan::updateOrCreate(['judul' => $item['judul']], $item);
        }
    }
}
