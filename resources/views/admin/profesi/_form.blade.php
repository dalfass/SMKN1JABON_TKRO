@php
    $isEdit = isset($profesi);
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.profesi.update', $profesi) : route('admin.profesi.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <label class="admin-label">Nama Profesi</label>
    <input type="text" name="nama_profesi" class="admin-input" value="{{ old('nama_profesi', $profesi->nama_profesi ?? '') }}" required>

    <label class="admin-label">Deskripsi Singkat</label>
    <textarea name="deskripsi" class="admin-input" rows="3">{{ old('deskripsi', $profesi->deskripsi ?? '') }}</textarea>

    <label class="admin-label">Icon (emoji)</label>
    <input type="text" name="icon" class="admin-input" style="max-width:140px;" placeholder="🔧" value="{{ old('icon', $profesi->icon ?? '') }}">
    <p class="admin-hint">Bisa isi emoji apa saja, contoh: 🔧 ⚡ 🏪</p>

    <label class="admin-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="admin-input" style="max-width:140px;" value="{{ old('urutan', $profesi->urutan ?? 0) }}" min="0">

    <button type="submit" class="btn btn-accent" style="margin-top:12px;">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Profesi' }}</button>
    <a href="{{ route('admin.profesi.index') }}" class="btn btn-outline-dark" style="margin-top:12px;">Batal</a>
</form>
