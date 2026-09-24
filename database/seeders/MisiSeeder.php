<?php

namespace Database\Seeders;

use App\Models\Misi;
use Illuminate\Database\Seeder;

class MisiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['teks' => 'Menyiapkan tenaga kerja yang terampil di bidang otomotif serta beriman dan bertaqwa kepada Tuhan Yang Maha Esa.', 'urutan' => 1],
            ['teks' => 'Membekali peserta didik agar dapat mengembangkan diri secara berkelanjutan, menerapkan suasana kerja yang kondusif dengan berwawasan mutu.', 'urutan' => 2],
            ['teks' => 'Membina kerjasama yang harmonis dengan stake holder (pelaku industri dan bisnis otomotif), dalam rangka implementasi link and match.', 'urutan' => 3],
            ['teks' => 'Mendidik peserta didik agar mampu memilih karir, berkompetisi, dan mengembangkan sikap profesional dalam bidang Teknik Otomotif.', 'urutan' => 4],
        ];

        foreach ($data as $item) {
            Misi::updateOrCreate(['urutan' => $item['urutan']], $item);
        }
    }
}
