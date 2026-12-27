@extends('admin.layout')

@section('title', 'Profesi / Karir')

@php
    $iconLabels = [
        'wrench' => 'Kunci Pas',
        'clipboard' => 'Papan Jepit',
        'zap' => 'Petir',
        'check' => 'Centang',
        'shopping-bag' => 'Tas Belanja',
        'grid' => 'Grid',
        'briefcase' => 'Tas Kerja',
    ];
@endphp

@section('content')

    <div class="admin-toolbar">
        <a href="{{ route('admin.profesi.create') }}" class="btn btn-accent">+ Tambah Profesi</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:110px;">Icon</th>
                    <th>Nama Profesi</th>
                    <th>Deskripsi</th>
                    <th style="width:110px;">Urutan</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($profesis as $profesi)
                    <tr>
                        <td style="font-size:12.5px; color:var(--ink-soft);">{{ $iconLabels[$profesi->icon] ?? '—' }}</td>
                        <td>{{ $profesi->nama_profesi }}</td>
                        <td class="admin-desc-cell">{{ $profesi->deskripsi }}</td>
                        <td>{{ $profesi->urutan }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.profesi.edit', $profesi) }}" class="admin-action-link">Edit</a>
                                <form method="POST" action="{{ route('admin.profesi.destroy', $profesi) }}" onsubmit="return confirm('Hapus profesi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-action-link admin-action-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">Belum ada data profesi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
