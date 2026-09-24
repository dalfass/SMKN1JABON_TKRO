@php
    $isEdit = isset($fasilitas);
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.fasilitas.update', $fasilitas) : route('admin.fasilitas.store') }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <label class="admin-label">Nama Fasilitas</label>
    <input type="text" name="nama_fasilitas" class="admin-input" value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas ?? '') }}" required>

    <label class="admin-label">Jenis</label>
    <select name="jenis" class="admin-input">
        @php $selectedJenis = old('jenis', $fasilitas->jenis ?? ''); @endphp
        <option value="bengkel" {{ $selectedJenis === 'bengkel' ? 'selected' : '' }}>Bengkel</option>
        <option value="laboratorium" {{ $selectedJenis === 'laboratorium' ? 'selected' : '' }}>Laboratorium</option>
        <option value="ruang teori" {{ $selectedJenis === 'ruang teori' ? 'selected' : '' }}>Ruang Teori</option>
    </select>

    <label class="admin-label">Deskripsi</label>
    <textarea name="deskripsi" class="admin-input" rows="4">{{ old('deskripsi', $fasilitas->deskripsi ?? '') }}</textarea>

    <label class="admin-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="admin-input" style="max-width:140px;" value="{{ old('urutan', $fasilitas->urutan ?? 0) }}" min="0">

    <label class="admin-label">Foto</label>
    @if($isEdit && $fasilitas->gambar)
        <div class="admin-current-photo">
            <img src="{{ asset('storage/' . $fasilitas->gambar) }}" alt="{{ $fasilitas->nama_fasilitas }}">
            <span>Foto saat ini — unggah file baru untuk menggantinya.</span>
        </div>
    @endif
    <input type="file" name="gambar" class="admin-input" accept="image/*">
    <p class="admin-hint">Format JPG/PNG/WebP. Rasio disarankan 4:3 (landscape), maks 4MB, maks 4000×4000 piksel.</p>

    <button type="submit" class="btn btn-accent" style="margin-top:12px;">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Fasilitas' }}</button>
    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-outline-dark" style="margin-top:12px;">Batal</a>
</form>
