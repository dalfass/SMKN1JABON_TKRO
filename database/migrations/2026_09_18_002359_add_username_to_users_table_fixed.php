<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration ini menjadi no-op bila kolom `username` sudah ada (dibuat oleh
 * 2024_01_11_000001). File dipertahankan supaya riwayat tabel `migrations`
 * di database yang sudah berjalan tetap konsisten.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'username')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
        });
    }

    public function down(): void
    {
        // Sengaja kosong: kolom `username` dimiliki oleh 2024_01_11_000001,
        // jadi rollback-nya ditangani di sana.
    }
};
