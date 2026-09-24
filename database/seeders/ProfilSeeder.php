<?php

namespace Database\Seeders;

use App\Models\Profil;
use Illuminate\Database\Seeder;

class ProfilSeeder extends Seeder
{
    public function run(): void
    {
        Profil::updateOrCreate(
            ['id' => 1],
            [
                'nama_sekolah' => 'SMK Negeri 1 Jabon',
                'visi' => 'Visi Kompetensi Keahlian Teknik Kendaraan Ringan Otomotif adalah menjadi penyelenggara pendidikan dan pelatihan di bidang teknologi otomotif yang menghasilkan tenaga kerja siap pakai di bidang otomotif yang profesional, dipercaya oleh masyarakat dan Dunia Usaha/Dunia Industri.',
                'tujuan_intro' => 'Kompetensi Keahlian Teknik Kendaraan Ringan Otomotif di SMK Negeri 1 Jabon bertujuan untuk:',
            ]
        );
    }
}
