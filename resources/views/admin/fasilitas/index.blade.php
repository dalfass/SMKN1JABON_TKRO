@extends('admin.layout')

@section('title', 'Fasilitas')

@section('content')

    <div class="admin-toolbar">
        <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-accent">+ Tambah Fasilitas</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">Foto</th>
                    <th>Nama Fasilitas</th>
                    <th>Jenis</th>
                    <th style="width:110px;">Urutan</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fasilitas as $item)
                    <tr>
                        <td>
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="admin-thumb" alt="{{ $item->nama_fasilitas }}">
                            @else
                                <div class="admin-thumb admin-thumb-empty">—</div>
                            @endif
                        </td>
                        <td>{{ $item->nama_fasilitas }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>{{ $item->urutan }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.fasilitas.edit', $item) }}" class="admin-action-link">Edit</a>
                                <form method="POST" action="{{ route('admin.fasilitas.destroy', $item) }}" onsubmit="return confirm('Hapus fasilitas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-action-link admin-action-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">Belum ada data fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
