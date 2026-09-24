<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontaks = Kontak::orderBy('urutan')->get();
        return view('admin.kontak.index', compact('kontaks'));
    }

    public function create()
    {
        return view('admin.kontak.create');
    }

    public function store(Request $request)
    {
        $kontak = Kontak::create($this->validated($request));
        ActivityLog::record("Menambahkan kontak: {$kontak->label} ({$kontak->jenis}).");

        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function edit(Kontak $kontak)
    {
        return view('admin.kontak.edit', compact('kontak'));
    }

    public function update(Request $request, Kontak $kontak)
    {
        $kontak->update($this->validated($request));
        ActivityLog::record("Mengubah kontak: {$kontak->label} ({$kontak->jenis}).");

        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil diperbarui.');
    }

    public function destroy(Kontak $kontak)
    {
        $label = "{$kontak->label} ({$kontak->jenis})";
        $kontak->delete();
        ActivityLog::record("Menghapus kontak: {$label}.");

        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'jenis' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['urutan'] = $validated['urutan'] ?? 0;

        return $validated;
    }
}
