
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom url_berita sudah dibuat
        // di migration create_profils_table.
    }

    public function down(): void
    {
        // Tidak perlu menghapus kolom url_berita.
    }
};
