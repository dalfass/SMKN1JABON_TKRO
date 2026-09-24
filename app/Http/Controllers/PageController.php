<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\GaleriKegiatan;
use App\Models\Kontak;
use App\Models\Misi;
use App\Models\Profil;
use App\Models\Testimoni;
use App\Models\Tujuan;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    /**
     * Halaman utama: Profil & Identitas Jurusan
     * (Deskripsi, Visi Misi Tujuan, Struktur Organisasi)
     * -> menggunakan Eloquent ORM
     */
    public function home()
    {
        $kaprog = Guru::kaprog()->orderBy('urutan')->first();
        $instrukturs = Guru::instruktur()->orderBy('urutan')->get();

        $profil = Profil::first();
        $misis = Misi::orderBy('urutan')->get();
        $tujuans = Tujuan::orderBy('urutan')->get();

        return view('pages.home', compact('kaprog', 'instrukturs', 'profil', 'misis', 'tujuans'));
    }

    /**
     * Halaman Galeri: Fasilitas & Sarana Prasarana + Kegiatan & Prestasi
     * -> menggunakan Query Builder (fasilitas) + Eloquent ORM (galeri kegiatan)
     */
    public function galeri()
    {
        $fasilitas = DB::table('fasilitas')
            ->select('id', 'nama_fasilitas', 'deskripsi', 'gambar', 'jenis')
            ->orderBy('urutan')
            ->get();

        $jenisFasilitas = DB::table('fasilitas')
            ->select('jenis')
            ->distinct()
            ->whereNotNull('jenis')
            ->pluck('jenis');

        $galeriKegiatan = GaleriKegiatan::orderBy('urutan')->get();

        return view('pages.galeri', compact('fasilitas', 'jenisFasilitas', 'galeriKegiatan'));
    }

    /**
     * Halaman Prospek Kerja & Peluang Karir
     * (Daftar Profesi Lulusan + Testimoni Alumni)
     * -> menggunakan Query Builder
     */
    public function karir()
    {
        $profesis = DB::table('profesis')
            ->orderBy('urutan')
            ->get();

        $testimonis = Testimoni::orderBy('urutan')->get();

        return view('pages.karir', compact('profesis', 'testimonis'));
    }

    /**
     * Halaman Kontak
     * -> menggunakan Eloquent ORM
     */
    public function kontak()
    {
        $kontaks = Kontak::orderBy('urutan')->get()->groupBy('jenis');

        return view('pages.kontak', compact('kontaks'));
    }

    /**
     * robots.txt — dibuat dinamis (bukan file statis) supaya otomatis
     * mengikuti domain sungguhan (APP_URL) tanpa perlu diedit manual.
     */
    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /login',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * sitemap.xml — daftar halaman publik untuk mesin pencari.
     * Dibuat dinamis lewat route(), otomatis mengikuti domain sungguhan.
     */
    public function sitemap()
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('galeri'), 'priority' => '0.8'],
            ['loc' => route('karir'), 'priority' => '0.8'],
            ['loc' => route('kontak'), 'priority' => '0.7'],
        ];

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
