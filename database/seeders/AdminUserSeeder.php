<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat akun admin awal HANYA jika belum ada.
     * Jika akun sudah ada, tidak ada yang diubah, sehingga password yang sudah
     * diganti admin tidak ter-reset ke default saat seeder dijalankan ulang.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admintkro2026'],
            [
                'name' => 'Admin TKRO',
                'email' => 'admin@tkro.sch.id',
                'password' => Hash::make('tkro12345'),
            ]
        );
    }
}
