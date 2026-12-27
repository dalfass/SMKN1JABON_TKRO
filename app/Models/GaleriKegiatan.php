<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GaleriKegiatan extends Model
{
    use HasFactory;

    protected $table = 'galeri_kegiatans';

    protected $fillable = [
        'judul',
        'deskripsi',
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
