<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admintkro2026'],
            [
                'name' => 'Admin TKRO',
                'email' => 'admin@tkro.sch.id',
                'password' => Hash::make('tkro12345'),
            ]
        );
    }
}
