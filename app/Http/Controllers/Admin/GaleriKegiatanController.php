<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\GaleriKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriKegiatanController extends Controller
{
    public function index()
    {
        $galeri = GaleriKegiatan::orderBy('urutan')->get();
        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('galeri', 'public');
        }

        $item = GaleriKegiatan::create($data);
        ActivityLog::record("Menambahkan galeri kegiatan: {$item->judul}.");

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri kegiatan berhasil ditambahkan.');
    }

    public function edit(GaleriKegiatan $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, GaleriKegiatan $galeri)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            if ($galeri->foto) {
                Storage::disk('public')->delete($galeri->foto);
            }
            $data['foto'] = $request->file('foto')->store('galeri', 'public');
        }

        $galeri->update($data);
        ActivityLog::record("Mengubah galeri kegiatan: {$galeri->judul}.");

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri kegiatan berhasil diperbarui.');
    }

    public function destroy(GaleriKegiatan $galeri)
    {
        if ($galeri->foto) {
            Storage::disk('public')->delete($galeri->foto);
        }
        $judul = $galeri->judul;
        $galeri->delete();
        ActivityLog::record("Menghapus galeri kegiatan: {$judul}.");

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri kegiatan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096', 'dimensions:max_width=4000,max_height=4000'],
        ], [
            'foto.dimensions' => 'Dimensi foto terlalu besar (maksimal 4000×4000 piksel). Kompres atau perkecil dulu ukurannya.',
        ]);

        $validated['urutan'] = $validated['urutan'] ?? 0;
        unset($validated['foto']);

        return $validated;
    }
}
