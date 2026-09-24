<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profils', function (Blueprint $table) {
            if (!Schema::hasColumn('profils', 'url_berita')) {
                $table->string('url_berita')->nullable()->after('logo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profils', function (Blueprint $table) {
            if (Schema::hasColumn('profils', 'url_berita')) {
                $table->dropColumn('url_berita');
            }
        });
    }
};
