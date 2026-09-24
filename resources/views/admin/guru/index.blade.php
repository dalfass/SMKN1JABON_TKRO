@extends('admin.layout')

@section('title', 'Guru & Organisasi')

@section('content')

    <div class="admin-toolbar">
        <a href="{{ route('admin.guru.create') }}" class="btn btn-accent">+ Tambah Guru</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">Foto</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th style="width:110px;">Urutan</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gurus as $guru)
                    <tr>
                        <td>
                            @if($guru->foto)
                                <img src="{{ asset('storage/' . $guru->foto) }}" class="admin-thumb" alt="{{ $guru->nama }}">
                            @else
                                <div class="admin-thumb admin-thumb-empty">—</div>
                            @endif
                        </td>
                        <td>
                            {{ $guru->nama }}
                            @if($guru->is_kaprog)
                                <span class="admin-badge">Kaprog</span>
                            @endif
                        </td>
                        <td>{{ $guru->jabatan }}</td>
                        <td>{{ $guru->urutan }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.guru.edit', $guru) }}" class="admin-action-link">Edit</a>
                                <form method="POST" action="{{ route('admin.guru.destroy', $guru) }}" onsubmit="return confirm('Hapus data guru ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-action-link admin-action-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">Belum ada data guru.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
