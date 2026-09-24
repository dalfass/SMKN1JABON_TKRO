@extends('admin.layout')

@section('title', 'Kontak')

@section('content')

    <div class="admin-toolbar">
        <a href="{{ route('admin.kontak.create') }}" class="btn btn-accent">+ Tambah Kontak</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:110px;">Jenis</th>
                    <th>Label</th>
                    <th>Isi</th>
                    <th style="width:110px;">Urutan</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kontaks as $kontak)
                    <tr>
                        <td><span class="admin-badge admin-badge-neutral">{{ $kontak->jenis }}</span></td>
                        <td>{{ $kontak->label }}</td>
                        <td class="admin-desc-cell">{{ $kontak->value }}</td>
                        <td>{{ $kontak->urutan }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.kontak.edit', $kontak) }}" class="admin-action-link">Edit</a>
                                <form method="POST" action="{{ route('admin.kontak.destroy', $kontak) }}" onsubmit="return confirm('Hapus kontak ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-action-link admin-action-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">Belum ada data kontak.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
