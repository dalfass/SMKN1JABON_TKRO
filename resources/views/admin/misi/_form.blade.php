@php
    $isEdit = isset($misi);
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.misi.update', $misi) : route('admin.misi.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <label class="admin-label">Teks Poin Misi</label>
    <textarea name="teks" class="admin-input" rows="4" required>{{ old('teks', $misi->teks ?? '') }}</textarea>

    <label class="admin-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="admin-input" style="max-width:140px;" value="{{ old('urutan', $misi->urutan ?? 0) }}" min="0">

    <button type="submit" class="btn btn-accent" style="margin-top:12px;">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Poin' }}</button>
    <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-dark" style="margin-top:12px;">Batal</a>
</form>
