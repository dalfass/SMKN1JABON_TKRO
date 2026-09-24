<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            ProfilSeeder::class,
            MisiSeeder::class,
            TujuanSeeder::class,
            GuruSeeder::class,
            FasilitasSeeder::class,
            ProfesiSeeder::class,
            KontakSeeder::class,
            TestimoniSeeder::class,
            GaleriKegiatanSeeder::class,
        ]);
    }
}
