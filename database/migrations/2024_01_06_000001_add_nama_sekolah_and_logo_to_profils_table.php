<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profils', function (Blueprint $table) {
            if (!Schema::hasColumn('profils', 'nama_sekolah')) {
                $table->string('nama_sekolah')->nullable()->after('id');
            }
            if (!Schema::hasColumn('profils', 'logo')) {
                $table->string('logo')->nullable()->after('nama_sekolah');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profils', function (Blueprint $table) {
            if (Schema::hasColumn('profils', 'nama_sekolah')) {
                $table->dropColumn('nama_sekolah');
            }
            if (Schema::hasColumn('profils', 'logo')) {
                $table->dropColumn('logo');
            }
        });
    }
};
