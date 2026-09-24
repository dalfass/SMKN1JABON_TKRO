@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

    <p style="color:var(--ink-soft); margin-bottom:24px;">
        Ringkasan konten yang tampil di website Jurusan TKRO.
    </p>

    <div class="admin-stat-grid">
        <a href="{{ route('admin.guru.index') }}" class="admin-stat-card">
            <span class="admin-stat-num">{{ $counts['guru'] }}</span>
            <span class="admin-stat-label">Guru &amp; Instruktur</span>
        </a>
        <a href="{{ route('admin.fasilitas.index') }}" class="admin-stat-card">
            <span class="admin-stat-num">{{ $counts['fasilitas'] }}</span>
            <span class="admin-stat-label">Fasilitas / Bengkel</span>
        </a>
        <a href="{{ route('admin.profesi.index') }}" class="admin-stat-card">
            <span class="admin-stat-num">{{ $counts['profesi'] }}</span>
            <span class="admin-stat-label">Profesi Lulusan</span>
        </a>
        <a href="{{ route('admin.kontak.index') }}" class="admin-stat-card">
            <span class="admin-stat-num">{{ $counts['kontak'] }}</span>
            <span class="admin-stat-label">Kanal Kontak</span>
        </a>
        <a href="{{ route('admin.testimoni.index') }}" class="admin-stat-card">
            <span class="admin-stat-num">{{ $counts['testimoni'] }}</span>
            <span class="admin-stat-label">Testimoni Alumni</span>
        </a>
        <a href="{{ route('admin.galeri.index') }}" class="admin-stat-card">
            <span class="admin-stat-num">{{ $counts['galeri'] }}</span>
            <span class="admin-stat-label">Galeri Kegiatan</span>
        </a>
    </div>

    <h3 class="admin-section-title">Aksi Cepat</h3>
    <div class="admin-quick-actions">
        <a href="{{ route('admin.guru.create') }}" class="btn btn-accent">+ Tambah Guru</a>
        <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-accent">+ Tambah Fasilitas</a>
        <a href="{{ route('admin.profesi.create') }}" class="btn btn-accent">+ Tambah Profesi</a>
        <a href="{{ route('admin.kontak.create') }}" class="btn btn-accent">+ Tambah Kontak</a>
        <a href="{{ route('admin.testimoni.create') }}" class="btn btn-accent">+ Tambah Testimoni</a>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-accent">+ Tambah Galeri</a>
    </div>

    <div class="admin-dashboard-columns">
        <div>
            <h3 class="admin-section-title">Kelengkapan Data</h3>
            <ul class="admin-checklist">
                @forelse($checklist as $item)
                    <li>
                        <a href="{{ $item['link'] }}" class="admin-checklist-item is-warn">
                            <span class="admin-checklist-icon">!</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                @empty
                    <li>
                        <div class="admin-checklist-item is-ok" style="cursor:default;">
                            <span class="admin-checklist-icon">✓</span>
                            <span>Semua data sudah lengkap. Mantap!</span>
                        </div>
                    </li>
                @endforelse
            </ul>
        </div>

        <div>
            <h3 class="admin-section-title">Aktivitas Terbaru</h3>
            <ul class="admin-recent-activity">
                @forelse($recentLogs as $log)
                    <li>
                        <span class="admin-recent-time">{{ $log->created_at->format('d M, H:i') }}</span>
                        <span class="admin-recent-desc">{{ $log->description }}</span>
                        <span class="admin-recent-user">{{ $log->user->name ?? '—' }}</span>
                    </li>
                @empty
                    <li class="admin-empty" style="border:none;">Belum ada aktivitas tercatat.</li>
                @endforelse
            </ul>
            @if($recentLogs->isNotEmpty())
                <a href="{{ route('admin.log.index') }}" class="admin-action-link" style="display:inline-block; margin-top:12px;">Lihat semua log aktivitas →</a>
            @endif
        </div>
    </div>

@endsection
