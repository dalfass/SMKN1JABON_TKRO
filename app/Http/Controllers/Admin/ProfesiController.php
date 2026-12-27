<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Profesi;
use Illuminate\Http\Request;

class ProfesiController extends Controller
{
    public function index()
    {
        $profesis = Profesi::orderBy('urutan')->get();
        return view('admin.profesi.index', compact('profesis'));
    }

    public function create()
    {
        return view('admin.profesi.create');
    }

    public function store(Request $request)
    {
        $profesi = Profesi::create($this->validated($request));
        ActivityLog::record("Menambahkan profesi: {$profesi->nama_profesi}.");

        return redirect()->route('admin.profesi.index')->with('success', 'Profesi berhasil ditambahkan.');
    }

    public function edit(Profesi $profesi)
    {
        return view('admin.profesi.edit', compact('profesi'));
    }

    public function update(Request $request, Profesi $profesi)
    {
        $profesi->update($this->validated($request));
        ActivityLog::record("Mengubah profesi: {$profesi->nama_profesi}.");

        return redirect()->route('admin.profesi.index')->with('success', 'Profesi berhasil diperbarui.');
    }

    public function destroy(Profesi $profesi)
    {
        $nama = $profesi->nama_profesi;
        $profesi->delete();
        ActivityLog::record("Menghapus profesi: {$nama}.");

        return redirect()->route('admin.profesi.index')->with('success', 'Profesi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'nama_profesi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'in:wrench,clipboard,zap,check,shopping-bag,grid,briefcase'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['urutan'] = $validated['urutan'] ?? 0;

        return $validated;
    }
}
