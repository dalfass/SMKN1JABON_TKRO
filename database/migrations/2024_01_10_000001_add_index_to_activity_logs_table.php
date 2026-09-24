<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        try {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->index('created_at');
            });
        } catch (\Throwable $e) {
            // Index sudah ada (misalnya di instalasi baru yang migration
            // awalnya sudah menyertakan index ini) — aman diabaikan.
        }
    }

    public function down(): void
    {
        try {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->dropIndex('activity_logs_created_at_index');
            });
        } catch (\Throwable $e) {
            // Index memang tidak ada — aman diabaikan.
        }
    }
};
