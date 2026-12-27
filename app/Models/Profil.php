<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Profil extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_sekolah',
        'logo',
        'url_berita',
        'visi',
        'tujuan_intro',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo
            ? Storage::disk('s3')->url($this->logo)
            : null;
    }
}
