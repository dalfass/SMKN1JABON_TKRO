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

    <label class="admin-label">Icon</label>
    @php $selectedIcon = old('icon', $profesi->icon ?? 'briefcase'); @endphp
    <select name="icon" class="admin-input" style="max-width:220px;">
        <option value="wrench" {{ $selectedIcon === 'wrench' ? 'selected' : '' }}>🔧 Kunci Pas (perbaikan/mekanik)</option>
        <option value="clipboard" {{ $selectedIcon === 'clipboard' ? 'selected' : '' }}>📋 Papan Jepit (administrasi/servis)</option>
        <option value="zap" {{ $selectedIcon === 'zap' ? 'selected' : '' }}>⚡ Petir (kelistrikan)</option>
        <option value="check" {{ $selectedIcon === 'check' ? 'selected' : '' }}>✅ Centang (kualitas/QC)</option>
        <option value="shopping-bag" {{ $selectedIcon === 'shopping-bag' ? 'selected' : '' }}>🛍️ Tas Belanja (wirausaha)</option>
        <option value="grid" {{ $selectedIcon === 'grid' ? 'selected' : '' }}>▦ Grid (industri/pabrik)</option>
        <option value="briefcase" {{ $selectedIcon === 'briefcase' ? 'selected' : '' }}>💼 Tas Kerja (umum)</option>
    </select>
    <p class="admin-hint">Ikon ditampilkan sebagai SVG di halaman publik, bukan emoji.</p>

    <label class="admin-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="admin-input" style="max-width:140px;" value="{{ old('urutan', $profesi->urutan ?? 0) }}" min="0">

    <button type="submit" class="btn btn-accent" style="margin-top:12px;">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Profesi' }}</button>
    <a href="{{ route('admin.profesi.index') }}" class="btn btn-outline-dark" style="margin-top:12px;">Batal</a>
</form>
