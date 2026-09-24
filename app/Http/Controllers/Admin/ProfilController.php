<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Misi;
use App\Models\Profil;
use App\Models\Tujuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = Profil::first();
        $misis = Misi::orderBy('urutan')->get();
        $tujuans = Tujuan::orderBy('urutan')->get();

        return view('admin.profil.index', compact('profil', 'misis', 'tujuans'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_sekolah' => ['nullable', 'string', 'max:255'],
            'url_berita' => ['nullable', 'url', 'max:255'],
            'visi' => ['nullable', 'string'],
            'tujuan_intro' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:1024', 'dimensions:max_width=2000,max_height=2000'],
        ], [
            'logo.dimensions' => 'Dimensi logo terlalu besar (maksimal 2000×2000 piksel). Kompres atau perkecil dulu ukurannya.',
        ]);

        $profil = Profil::first();
        $logoChanged = $request->hasFile('logo');

        if ($logoChanged) {
            if ($profil && $profil->logo) {
                Storage::disk('public')->delete($profil->logo);
            }
            $validated['logo'] = $request->file('logo')->store('profil', 'public');
        } else {
            unset($validated['logo']);
        }

        if ($profil) {
            $profil->update($validated);
        } else {
            Profil::create($validated);
        }

        ActivityLog::record('Memperbarui profil sekolah (nama/visi/tujuan)' . ($logoChanged ? ' + logo baru' : '') . '.');

        return redirect()->route('admin.profil.index')->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}
