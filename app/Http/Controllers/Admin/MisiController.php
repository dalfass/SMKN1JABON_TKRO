<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Misi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MisiController extends Controller
{
    public function create()
    {
        return view('admin.misi.create');
    }

    public function store(Request $request)
    {
        $misi = Misi::create($this->validated($request));
        ActivityLog::record('Menambahkan poin misi: ' . Str::limit($misi->teks, 60));

        return redirect()->route('admin.profil.index')->with('success', 'Poin misi berhasil ditambahkan.');
    }

    public function edit(Misi $misi)
    {
        return view('admin.misi.edit', compact('misi'));
    }

    public function update(Request $request, Misi $misi)
    {
        $misi->update($this->validated($request));
        ActivityLog::record('Mengubah poin misi: ' . Str::limit($misi->teks, 60));

        return redirect()->route('admin.profil.index')->with('success', 'Poin misi berhasil diperbarui.');
    }

    public function destroy(Misi $misi)
    {
        $teks = Str::limit($misi->teks, 60);
        $misi->delete();
        ActivityLog::record("Menghapus poin misi: {$teks}");

        return redirect()->route('admin.profil.index')->with('success', 'Poin misi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'teks' => ['required', 'string'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['urutan'] = $validated['urutan'] ?? 0;

        return $validated;
    }
}
