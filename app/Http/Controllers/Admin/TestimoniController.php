<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Testimoni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimoniController extends Controller
{
    public function index()
    {
        $testimonis = Testimoni::orderBy('urutan')->get();
        return view('admin.testimoni.index', compact('testimonis'));
    }

    public function create()
    {
        return view('admin.testimoni.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('testimoni', 'public');
        }

        $testimoni = Testimoni::create($data);
        ActivityLog::record("Menambahkan testimoni: {$testimoni->nama}.");

        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimoni $testimoni)
    {
        return view('admin.testimoni.edit', compact('testimoni'));
    }

    public function update(Request $request, Testimoni $testimoni)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            if ($testimoni->foto) {
                Storage::disk('public')->delete($testimoni->foto);
            }
            $data['foto'] = $request->file('foto')->store('testimoni', 'public');
        }

        $testimoni->update($data);
        ActivityLog::record("Mengubah testimoni: {$testimoni->nama}.");

        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimoni $testimoni)
    {
        if ($testimoni->foto) {
            Storage::disk('public')->delete($testimoni->foto);
        }
        $nama = $testimoni->nama;
        $testimoni->delete();
        ActivityLog::record("Menghapus testimoni: {$nama}.");

        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tahun_lulus' => ['nullable', 'string', 'max:20'],
            'profesi_sekarang' => ['nullable', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048', 'dimensions:max_width=3000,max_height=3000'],
        ], [
            'foto.dimensions' => 'Dimensi foto terlalu besar (maksimal 3000×3000 piksel). Kompres atau perkecil dulu ukurannya.',
        ]);

        $validated['urutan'] = $validated['urutan'] ?? 0;
        unset($validated['foto']);

        return $validated;
    }
}
