<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profesis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_profesi'); // contoh: Mechanic / Service Advisor
            $table->text('deskripsi')->nullable();
            $table->string('icon')->nullable(); // nama icon (emoji/kelas ikon)
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profesis');
    }
};
