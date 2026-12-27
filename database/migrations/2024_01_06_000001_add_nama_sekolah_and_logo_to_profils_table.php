
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom nama_sekolah dan logo
        // sudah dibuat di migration create_profils_table.
    }

    public function down(): void
    {
        // Tidak perlu menghapus kolom karena
        // keduanya merupakan bagian dari tabel profils.
    }
};
