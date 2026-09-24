@php
    $isEdit = isset($kontak);
    $selectedJenis = old('jenis', $kontak->jenis ?? '');
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.kontak.update', $kontak) : route('admin.kontak.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <label class="admin-label">Jenis</label>
    <select name="jenis" class="admin-input">
        <option value="whatsapp" {{ $selectedJenis === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
        <option value="telepon" {{ $selectedJenis === 'telepon' ? 'selected' : '' }}>Telepon</option>
        <option value="email" {{ $selectedJenis === 'email' ? 'selected' : '' }}>Email</option>
        <option value="instagram" {{ $selectedJenis === 'instagram' ? 'selected' : '' }}>Instagram</option>
        <option value="youtube" {{ $selectedJenis === 'youtube' ? 'selected' : '' }}>YouTube</option>
        <option value="alamat" {{ $selectedJenis === 'alamat' ? 'selected' : '' }}>Alamat</option>
    </select>

    <label class="admin-label">Label</label>
    <input type="text" name="label" class="admin-input" placeholder="Contoh: Admin Jurusan TKRO" value="{{ old('label', $kontak->label ?? '') }}" required>

    <label class="admin-label">Isi</label>
    <input type="text" name="value" class="admin-input" placeholder="Contoh: 6281234567890" value="{{ old('value', $kontak->value ?? '') }}" required>
    <p class="admin-hint">
        WhatsApp/Telepon: isi angka saja dengan kode negara (contoh 6281234567890). Instagram/YouTube: isi link lengkap (https://...). Alamat: isi alamat lengkap.
    </p>

    <label class="admin-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="admin-input" style="max-width:140px;" value="{{ old('urutan', $kontak->urutan ?? 0) }}" min="0">

    <button type="submit" class="btn btn-accent" style="margin-top:12px;">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Kontak' }}</button>
    <a href="{{ route('admin.kontak.index') }}" class="btn btn-outline-dark" style="margin-top:12px;">Batal</a>
</form>
