<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('gurus', 'bidang_keahlian')) {
            Schema::table('gurus', function (Blueprint $table) {
                $table->dropColumn('bidang_keahlian');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('gurus', 'bidang_keahlian')) {
            Schema::table('gurus', function (Blueprint $table) {
                $table->string('bidang_keahlian')->nullable();
            });
        }
    }
};
