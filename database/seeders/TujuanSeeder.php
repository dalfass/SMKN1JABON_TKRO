<?php

namespace Database\Seeders;

use App\Models\Tujuan;
use Illuminate\Database\Seeder;

class TujuanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['teks' => 'Menghasilkan lulusan yang profesional, peka terhadap perkembangan ilmu pengetahuan dan teknologi khususnya bidang otomotif.', 'urutan' => 1],
            ['teks' => 'Mampu berkompetisi di tingkat nasional dan regional, serta memanfaatkan ilmu yang telah didapat.', 'urutan' => 2],
            ['teks' => 'Meningkatkan daya saing tamatan, baik lokal maupun nasional.', 'urutan' => 3],
            ['teks' => 'Membekali peserta didik dengan ilmu pengetahuan dan keterampilan sebagai bekal bagi yang berminat untuk melanjutkan ke perguruan tinggi.', 'urutan' => 4],
        ];

        foreach ($data as $item) {
            Tujuan::updateOrCreate(['urutan' => $item['urutan']], $item);
        }
    }
}
