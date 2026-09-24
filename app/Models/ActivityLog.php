<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'description',
        'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cara singkat mencatat aktivitas dari mana saja:
     * ActivityLog::record("Menambahkan guru: Budi Santoso");
     */
    public static function record(string $description): void
    {
        static::create([
            'user_id' => auth()->id(),
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}
