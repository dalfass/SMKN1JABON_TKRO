@php
    $isEdit = isset($testimoni);
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.testimoni.update', $testimoni) : route('admin.testimoni.store') }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <label class="admin-label">Nama Alumni</label>
    <input type="text" name="nama" class="admin-input" value="{{ old('nama', $testimoni->nama ?? '') }}" required>

    <label class="admin-label">Tahun Lulus</label>
    <input type="text" name="tahun_lulus" class="admin-input" style="max-width:160px;" placeholder="Contoh: 2022" value="{{ old('tahun_lulus', $testimoni->tahun_lulus ?? '') }}">

    <label class="admin-label">Profesi Sekarang</label>
    <input type="text" name="profesi_sekarang" class="admin-input" placeholder="Contoh: Teknisi di Auto2000" value="{{ old('profesi_sekarang', $testimoni->profesi_sekarang ?? '') }}">

    <label class="admin-label">Isi Testimoni</label>
    <textarea name="isi" class="admin-input" rows="4" required>{{ old('isi', $testimoni->isi ?? '') }}</textarea>

    <label class="admin-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="admin-input" style="max-width:140px;" value="{{ old('urutan', $testimoni->urutan ?? 0) }}" min="0">

    <label class="admin-label">Foto</label>
    @if($isEdit && $testimoni->foto)
        <div class="admin-current-photo">
            <img src="{{ asset('storage/' . $testimoni->foto) }}" alt="{{ $testimoni->nama }}" style="width:60px; height:60px; border-radius:50%; object-fit:cover;">
            <span>Foto saat ini — unggah file baru untuk menggantinya.</span>
        </div>
    @endif
    <input type="file" name="foto" class="admin-input" accept="image/*">
    <p class="admin-hint">Format JPG/PNG/WebP, sebaiknya foto wajah persegi (1:1), maks 2MB, maks 3000×3000 piksel. Boleh dikosongkan jika belum ada foto.</p>

    <button type="submit" class="btn btn-accent" style="margin-top:12px;">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Testimoni' }}</button>
    <a href="{{ route('admin.testimoni.index') }}" class="btn btn-outline-dark" style="margin-top:12px;">Batal</a>
</form>
