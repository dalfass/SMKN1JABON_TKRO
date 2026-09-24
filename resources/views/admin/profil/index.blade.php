@extends('admin.layout')

@section('title', 'Profil Sekolah')

@section('content')

    <div class="admin-form-card" style="max-width:720px; margin-bottom:28px;">
        <form method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label class="admin-label">Nama Sekolah</label>
            <input type="text" name="nama_sekolah" class="admin-input" placeholder="Contoh: SMK Negeri 1 Jabon" value="{{ old('nama_sekolah', $profil->nama_sekolah ?? '') }}">
            <p class="admin-hint">Tampil di navbar &amp; footer situs, di bawah/di samping nama jurusan.</p>

            <label class="admin-label">Logo Sekolah</label>
            @if($profil && $profil->logo_url)
                <div class="admin-current-photo">
                    <img src="{{ $profil->logo_url }}" alt="Logo sekolah" style="width:60px; height:60px; object-fit:contain; background:#fff; border-radius:3px; border:1px solid var(--line);">
                    <span>Logo saat ini — unggah file baru untuk menggantinya.</span>
                </div>
            @endif
            <input type="file" name="logo" class="admin-input" accept="image/*">
            <p class="admin-hint">Format JPG/PNG/WebP, sebaiknya persegi dengan latar transparan (PNG), maks 1MB, maks 2000×2000 piksel.</p>

            <label class="admin-label">URL Berita Sekolah</label>
            <input type="url" name="url_berita" class="admin-input" placeholder="https://www.smkn1jabon.sch.id/berita" value="{{ old('url_berita', $profil->url_berita ?? '') }}">
            <p class="admin-hint">
                Link ke halaman berita/pengumuman di website sekolah utama. Kalau diisi, akan muncul
                sebagai link "Berita Sekolah ↗" di navbar &amp; footer situs ini. Kosongkan kalau belum ada.
            </p>

            <hr style="border:none; border-top:1px dashed var(--line); margin:22px 0;">

            <label class="admin-label">Visi</label>
            <textarea name="visi" class="admin-input" rows="5">{{ old('visi', $profil->visi ?? '') }}</textarea>

            <label class="admin-label">Kalimat Pembuka Tujuan</label>
            <textarea name="tujuan_intro" class="admin-input" rows="3">{{ old('tujuan_intro', $profil->tujuan_intro ?? '') }}</textarea>
            <p class="admin-hint">Kalimat ini tampil sebelum daftar poin Tujuan di halaman Profil.</p>

            <button type="submit" class="btn btn-accent" style="margin-top:12px;">Simpan Profil Sekolah</button>
        </form>
    </div>

    <div class="admin-toolbar" style="display:flex; justify-content:space-between; align-items:center;">
        <h3 style="margin:0; text-transform:uppercase; font-size:16px; letter-spacing:0.03em;">Poin Misi</h3>
        <a href="{{ route('admin.misi.create') }}" class="btn btn-accent">+ Tambah Poin Misi</a>
    </div>

    <div class="admin-table-wrap" style="margin-bottom:32px;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:70px;">Urutan</th>
                    <th>Teks</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($misis as $misi)
                    <tr>
                        <td>{{ $misi->urutan }}</td>
                        <td class="admin-desc-cell">{{ $misi->teks }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.misi.edit', $misi) }}" class="admin-action-link">Edit</a>
                                <form method="POST" action="{{ route('admin.misi.destroy', $misi) }}" onsubmit="return confirm('Hapus poin misi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-action-link admin-action-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="admin-empty">Belum ada poin misi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-toolbar" style="display:flex; justify-content:space-between; align-items:center;">
        <h3 style="margin:0; text-transform:uppercase; font-size:16px; letter-spacing:0.03em;">Poin Tujuan</h3>
        <a href="{{ route('admin.tujuan.create') }}" class="btn btn-accent">+ Tambah Poin Tujuan</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:70px;">Urutan</th>
                    <th>Teks</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tujuans as $tujuan)
                    <tr>
                        <td>{{ $tujuan->urutan }}</td>
                        <td class="admin-desc-cell">{{ $tujuan->teks }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.tujuan.edit', $tujuan) }}" class="admin-action-link">Edit</a>
                                <form method="POST" action="{{ route('admin.tujuan.destroy', $tujuan) }}" onsubmit="return confirm('Hapus poin tujuan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-action-link admin-action-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="admin-empty">Belum ada poin tujuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
