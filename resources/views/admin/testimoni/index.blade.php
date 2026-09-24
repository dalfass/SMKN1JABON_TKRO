@extends('admin.layout')

@section('title', 'Testimoni Alumni')

@section('content')

    <div class="admin-toolbar">
        <a href="{{ route('admin.testimoni.create') }}" class="btn btn-accent">+ Tambah Testimoni</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">Foto</th>
                    <th>Nama</th>
                    <th>Profesi Sekarang</th>
                    <th style="width:110px;">Urutan</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonis as $testimoni)
                    <tr>
                        <td>
                            @if($testimoni->foto)
                                <img src="{{ asset('storage/' . $testimoni->foto) }}" class="admin-thumb" style="border-radius:50%;" alt="{{ $testimoni->nama }}">
                            @else
                                <div class="admin-thumb admin-thumb-empty">—</div>
                            @endif
                        </td>
                        <td>{{ $testimoni->nama }} <span style="color:var(--ink-soft); font-size:12px;">({{ $testimoni->tahun_lulus }})</span></td>
                        <td>{{ $testimoni->profesi_sekarang }}</td>
                        <td>{{ $testimoni->urutan }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.testimoni.edit', $testimoni) }}" class="admin-action-link">Edit</a>
                                <form method="POST" action="{{ route('admin.testimoni.destroy', $testimoni) }}" onsubmit="return confirm('Hapus testimoni ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-action-link admin-action-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">Belum ada testimoni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
