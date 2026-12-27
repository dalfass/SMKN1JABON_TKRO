<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Mengubah nilai kolom `icon` di tabel `profesis` dari emoji lama
     * (contoh: 🔧) menjadi kunci ikon SVG baru (contoh: wrench).
     * Hanya kolom `icon` yang diubah — deskripsi, urutan, dan data lain
     * yang mungkin sudah diedit lewat panel admin TIDAK disentuh.
     */
    public function up(): void
    {
        $map = [
            '🔧' => 'wrench',
            '🧾' => 'clipboard',
            '📋' => 'clipboard',
            '⚡' => 'zap',
            '✅' => 'check',
            '🏪' => 'shopping-bag',
            '🛍' => 'shopping-bag',
            '🏭' => 'grid',
            '💼' => 'briefcase',
        ];

        $valid = ['wrench', 'clipboard', 'zap', 'check', 'shopping-bag', 'grid', 'briefcase'];

        foreach (DB::table('profesis')->select('id', 'icon')->get() as $row) {
            $icon = (string) $row->icon;

            // Sudah berupa kunci ikon yang valid → lewati.
            if (in_array($icon, $valid, true)) {
                continue;
            }

            // Buang variation selector emoji (U+FE0F) supaya pencocokan akurat.
            $normalized = str_replace("\u{FE0F}", '', $icon);

            DB::table('profesis')
                ->where('id', $row->id)
                ->update(['icon' => $map[$normalized] ?? 'briefcase']);
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan ke emoji — konversi ini satu arah.
    }
};
