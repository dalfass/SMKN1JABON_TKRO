@php
    $isEdit = isset($guru);
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.guru.update', $guru) : route('admin.guru.store') }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <label class="admin-label">Nama Lengkap + Gelar</label>
    <input type="text" name="nama" class="admin-input" value="{{ old('nama', $guru->nama ?? '') }}" required>

    <label class="admin-label">Jabatan</label>
    <input type="text" name="jabatan" class="admin-input" placeholder="Contoh: Guru Produktif, Instruktur Bengkel" value="{{ old('jabatan', $guru->jabatan ?? '') }}" required>

    <label class="admin-checkbox">
        <input type="checkbox" name="is_kaprog" value="1" {{ old('is_kaprog', $guru->is_kaprog ?? false) ? 'checked' : '' }}>
        <span>Jadikan sebagai Kepala Program Keahlian (Kaprog)</span>
    </label>

    <label class="admin-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="admin-input" style="max-width:140px;" value="{{ old('urutan', $guru->urutan ?? 0) }}" min="0">

    <label class="admin-label">Foto</label>
    @if($isEdit && $guru->foto)
        <div class="admin-current-photo">
            <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama }}">
            <span>Foto saat ini — unggah file baru untuk menggantinya.</span>
        </div>
    @endif
    <input type="file" name="foto" class="admin-input" accept="image/*">
    <p class="admin-hint">Format JPG/PNG/WebP. Rasio disarankan potrait 2:3 (contoh 472×709 px), maks 2MB, maks 3000×4000 piksel.</p>

    <button type="submit" class="btn btn-accent" style="margin-top:12px;">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Guru' }}</button>
    <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-dark" style="margin-top:12px;">Batal</a>
</form>
