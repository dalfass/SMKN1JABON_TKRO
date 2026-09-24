<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'is_kaprog',
        'urutan',
    ];

    protected $casts = [
        'is_kaprog' => 'boolean',
    ];

    /**
     * Scope untuk mengambil Kepala Program Keahlian.
     */
    public function scopeKaprog($query)
    {
        return $query->where('is_kaprog', true);
    }

    /**
     * Scope untuk mengambil jajaran guru/instruktur (selain kaprog).
     */
    public function scopeInstruktur($query)
    {
        return $query->where('is_kaprog', false);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }
}
