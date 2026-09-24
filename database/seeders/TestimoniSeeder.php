<?php

namespace Database\Seeders;

use App\Models\Testimoni;
use Illuminate\Database\Seeder;

class TestimoniSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Ahmad Rizki Pratama',
                'tahun_lulus' => '2022',
                'profesi_sekarang' => 'Teknisi di Auto2000',
                'isi' => 'Ilmu praktik yang saya dapat di bengkel sekolah benar-benar kepakai waktu magang dan langsung kerja. Alat-alatnya lengkap, jadi pas masuk industri saya nggak canggung lagi.',
                'urutan' => 1,
            ],
            [
                'nama' => 'Siti Nur Aisyah',
                'tahun_lulus' => '2021',
                'profesi_sekarang' => 'Service Advisor di Honda',
                'isi' => 'Guru-gurunya sabar ngajarin dari nol sampai bisa. Sekarang saya kerja di bidang yang saya suka, dan bekal komunikasi ke pelanggan juga kepakai dari pelajaran di sekolah.',
                'urutan' => 2,
            ],
            [
                'nama' => 'Bagas Dwi Saputra',
                'tahun_lulus' => '2023',
                'profesi_sekarang' => 'Wirausaha Bengkel Motor',
                'isi' => 'Awalnya cuma iseng buka bengkel kecil-kecilan pakai ilmu dari sekolah, sekarang alhamdulillah sudah punya pelanggan tetap sendiri.',
                'urutan' => 3,
            ],
        ];

        foreach ($data as $item) {
            Testimoni::updateOrCreate(['nama' => $item['nama']], $item);
        }
    }
}
