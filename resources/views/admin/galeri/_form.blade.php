@php
    $isEdit = isset($galeri);
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <label class="admin-label">Judul Kegiatan</label>
    <input type="text" name="judul" class="admin-input" value="{{ old('judul', $galeri->judul ?? '') }}" required>

    <label class="admin-label">Deskripsi</label>
    <textarea name="deskripsi" class="admin-input" rows="4">{{ old('deskripsi', $galeri->deskripsi ?? '') }}</textarea>

    <label class="admin-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="admin-input" style="max-width:140px;" value="{{ old('urutan', $galeri->urutan ?? 0) }}" min="0">

    <label class="admin-label">Foto</label>
    @if($isEdit && $galeri->foto)
        <div class="admin-current-photo">
            <img src="{{ asset('storage/' . $galeri->foto) }}" alt="{{ $galeri->judul }}">
            <span>Foto saat ini — unggah file baru untuk menggantinya.</span>
        </div>
    @endif
    <input type="file" name="foto" class="admin-input" accept="image/*">
    <p class="admin-hint">Format JPG/PNG/WebP. Rasio disarankan 4:3 (landscape), maks 4MB, maks 4000×4000 piksel.</p>

    <button type="submit" class="btn btn-accent" style="margin-top:12px;">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Galeri' }}</button>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-dark" style="margin-top:12px;">Batal</a>
</form>
