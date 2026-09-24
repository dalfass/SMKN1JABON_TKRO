<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('mata_pelajarans');
        Schema::dropIfExists('kompetensis');
    }

    public function down(): void
    {
        // Sengaja tidak dikembalikan — fitur Kurikulum & Kompetensi Kelulusan
        // sudah resmi dihapus dari aplikasi. Kalau suatu saat ingin
        // dihidupkan lagi, buat migration & model baru dari awal.
    }
};
