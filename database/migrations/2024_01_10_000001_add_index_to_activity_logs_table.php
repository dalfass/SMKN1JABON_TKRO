
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Indeks created_at sudah dibuat
        // di migration create_activity_logs_table.
    }

    public function down(): void
    {
        // Tidak perlu menghapus indeks.
    }
};
