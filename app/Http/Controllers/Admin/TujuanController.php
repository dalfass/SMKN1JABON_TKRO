<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Tujuan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TujuanController extends Controller
{
    public function create()
    {
        return view('admin.tujuan.create');
    }

    public function store(Request $request)
    {
        $tujuan = Tujuan::create($this->validated($request));
        ActivityLog::record('Menambahkan poin tujuan: ' . Str::limit($tujuan->teks, 60));

        return redirect()->route('admin.profil.index')->with('success', 'Poin tujuan berhasil ditambahkan.');
    }

    public function edit(Tujuan $tujuan)
    {
        return view('admin.tujuan.edit', compact('tujuan'));
    }

    public function update(Request $request, Tujuan $tujuan)
    {
        $tujuan->update($this->validated($request));
        ActivityLog::record('Mengubah poin tujuan: ' . Str::limit($tujuan->teks, 60));

        return redirect()->route('admin.profil.index')->with('success', 'Poin tujuan berhasil diperbarui.');
    }

    public function destroy(Tujuan $tujuan)
    {
        $teks = Str::limit($tujuan->teks, 60);
        $tujuan->delete();
        ActivityLog::record("Menghapus poin tujuan: {$teks}");

        return redirect()->route('admin.profil.index')->with('success', 'Poin tujuan berhasil dihapus.');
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
