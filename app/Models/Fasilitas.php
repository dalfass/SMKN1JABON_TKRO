<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = [
        'nama_fasilitas',
        'deskripsi',
        'gambar',
        'jenis',
        'urutan',
    ];

    public function getGambarUrlAttribute(): string
    {
        return $this->gambar
            ? Storage::disk('s3')->url($this->gambar)
            : asset('img/fasilitas-default.jpg');
    }
}
