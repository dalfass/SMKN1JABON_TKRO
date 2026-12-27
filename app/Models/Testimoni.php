<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Testimoni extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tahun_lulus',
        'profesi_sekarang',
        'isi',
        'foto',
        'urutan',
    ];

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto
            ? Storage::disk('s3')->url($this->foto)
            : null;
    }
}
