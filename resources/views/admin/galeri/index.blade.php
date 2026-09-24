@extends('admin.layout')

@section('title', 'Galeri Kegiatan')

@section('content')

    <div class="admin-toolbar">
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-accent">+ Tambah Galeri</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">Foto</th>
                    <th>Judul</th>
                    <th style="width:110px;">Urutan</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galeri as $item)
                    <tr>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" class="admin-thumb" alt="{{ $item->judul }}">
                            @else
                                <div class="admin-thumb admin-thumb-empty">—</div>
                            @endif
                        </td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->urutan }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.galeri.edit', $item) }}" class="admin-action-link">Edit</a>
                                <form method="POST" action="{{ route('admin.galeri.destroy', $item) }}" onsubmit="return confirm('Hapus galeri ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-action-link admin-action-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="admin-empty">Belum ada galeri kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
