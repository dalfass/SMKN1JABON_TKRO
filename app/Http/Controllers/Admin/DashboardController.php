<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Fasilitas;
use App\Models\GaleriKegiatan;
use App\Models\Guru;
use App\Models\Kontak;
use App\Models\Profesi;
use App\Models\Profil;
use App\Models\Testimoni;

class DashboardController extends Controller
{
    public function index()
    {
        $recentLogs = ActivityLog::with('user')->latest()->take(8)->get();

        $profil = Profil::first();
        $gurusWithoutFoto = Guru::whereNull('foto')->count();
        $fasilitasWithoutGambar = Fasilitas::whereNull('gambar')->count();
        $testimoniCount = Testimoni::count();
        $testimoniWithoutFoto = Testimoni::whereNull('foto')->count();
        $galeriCount = GaleriKegiatan::count();
        $galeriWithoutFoto = GaleriKegiatan::whereNull('foto')->count();

        $counts = [
            'guru' => Guru::count(),
            'fasilitas' => Fasilitas::count(),
            'profesi' => Profesi::count(),
            'kontak' => Kontak::count(),
            'testimoni' => $testimoniCount,
            'galeri' => $galeriCount,
        ];

        $checklist = [
            [
                'label' => 'Nama sekolah sudah diisi',
                'ok' => (bool) ($profil && $profil->nama_sekolah),
                'link' => route('admin.profil.index'),
            ],
            [
                'label' => 'Logo sekolah sudah diupload',
                'ok' => (bool) ($profil && $profil->logo),
                'link' => route('admin.profil.index'),
            ],
            [
                'label' => 'Ada Kepala Program Keahlian (Kaprog)',
                'ok' => Guru::where('is_kaprog', true)->exists(),
                'link' => route('admin.guru.index'),
            ],
            [
                'label' => $gurusWithoutFoto === 0 ? 'Semua guru sudah ada foto' : "{$gurusWithoutFoto} guru belum ada foto",
                'ok' => $gurusWithoutFoto === 0,
                'link' => route('admin.guru.index'),
            ],
            [
                'label' => $fasilitasWithoutGambar === 0 ? 'Semua fasilitas sudah ada foto' : "{$fasilitasWithoutGambar} fasilitas belum ada foto",
                'ok' => $fasilitasWithoutGambar === 0,
                'link' => route('admin.fasilitas.index'),
            ],
            [
                'label' => 'Ada minimal 1 testimoni alumni',
                'ok' => $testimoniCount > 0,
                'link' => route('admin.testimoni.index'),
            ],
            [
                'label' => $testimoniWithoutFoto === 0 ? 'Semua testimoni sudah ada foto' : "{$testimoniWithoutFoto} testimoni belum ada foto",
                'ok' => $testimoniWithoutFoto === 0,
                'link' => route('admin.testimoni.index'),
            ],
            [
                'label' => 'Ada minimal 1 galeri kegiatan/prestasi',
                'ok' => $galeriCount > 0,
                'link' => route('admin.galeri.index'),
            ],
            [
                'label' => $galeriWithoutFoto === 0 ? 'Semua galeri kegiatan sudah ada foto' : "{$galeriWithoutFoto} galeri kegiatan belum ada foto",
                'ok' => $galeriWithoutFoto === 0,
                'link' => route('admin.galeri.index'),
            ],
            [
                'label' => 'Kontak WhatsApp sudah diisi',
                'ok' => Kontak::where('jenis', 'whatsapp')->exists(),
                'link' => route('admin.kontak.index'),
            ],
            [
                'label' => 'Alamat sudah diisi (untuk peta lokasi)',
                'ok' => Kontak::where('jenis', 'alamat')->exists(),
                'link' => route('admin.kontak.index'),
            ],
        ];

        $checklist = array_values(array_filter($checklist, fn ($item) => !$item['ok']));

        return view('admin.dashboard', compact('counts', 'recentLogs', 'checklist'));
    }
}
