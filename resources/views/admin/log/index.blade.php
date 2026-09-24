@extends('admin.layout')

@section('title', 'Log Aktivitas')

@section('content')

    <form method="GET" action="{{ route('admin.log.index') }}" class="admin-filter-bar">
        <div>
            <label class="admin-label" style="margin-top:0;">Dari Tanggal</label>
            <input type="date" name="from" value="{{ $from }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label" style="margin-top:0;">Sampai Tanggal</label>
            <input type="date" name="to" value="{{ $to }}" class="admin-input">
        </div>
        <button type="submit" class="btn btn-accent">Terapkan Filter</button>
        @if($from || $to)
            <a href="{{ route('admin.log.index') }}" class="btn btn-outline-dark">Reset</a>
        @endif
    </form>

    @if($from || $to)
        <p class="admin-hint" style="margin:-10px 0 18px;">
            Menampilkan log
            @if($from) dari <strong>{{ \Illuminate\Support\Carbon::parse($from)->format('d M Y') }}</strong> @endif
            @if($to) sampai <strong>{{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }}</strong> @endif
            &mdash; total {{ $logs->total() }} baris ditemukan.
        </p>
    @endif

    <div class="admin-toolbar" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <p style="color:var(--ink-soft); margin:0;">
            Catatan aktivitas admin — login, logout, serta perubahan data di seluruh panel.
        </p>

        <button type="button" class="btn btn-outline-dark" id="openDeleteLogModal">Hapus Log Lama</button>
    </div>

    <div class="admin-modal-overlay" id="deleteLogModalOverlay">
        <div class="admin-modal">
            <h3>Hapus Log Lama</h3>
            <p>Pilih rentang waktu log yang ingin dihapus. Log yang lebih baru dari rentang ini akan tetap disimpan.</p>
            <form method="POST" action="{{ route('admin.log.destroyOld') }}" onsubmit="return confirm('Yakin ingin menghapus log yang dipilih? Tindakan ini tidak bisa dibatalkan.');">
                @csrf
                @method('DELETE')
                <input type="hidden" name="from" value="{{ $from }}">
                <input type="hidden" name="to" value="{{ $to }}">
                <select name="older_than_days" class="admin-input">
                    <option value="30">Lebih dari 30 hari</option>
                    <option value="90" selected>Lebih dari 90 hari</option>
                    <option value="180">Lebih dari 180 hari</option>
                    <option value="365">Lebih dari 1 tahun</option>
                    <option value="all">Semua log</option>
                </select>
                <div style="display:flex; gap:10px; margin-top:16px;">
                    <button type="submit" class="btn btn-accent">Hapus</button>
                    <button type="button" class="btn btn-outline-dark" id="closeDeleteLogModal">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:170px;">Waktu</th>
                    <th style="width:180px;">Admin</th>
                    <th>Aktivitas</th>
                    <th style="width:120px;">IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td style="font-family:var(--font-mono); font-size:12.5px; white-space:nowrap;">
                            {{ $log->created_at->format('d M Y, H:i') }}
                        </td>
                        <td>{{ $log->user->name ?? 'Tidak diketahui' }}</td>
                        <td>{{ $log->description }}</td>
                        <td style="font-family:var(--font-mono); font-size:12px; color:var(--ink-soft);">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="admin-empty">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="admin-pagination">
            @if($logs->onFirstPage())
                <span class="admin-pagination-link admin-pagination-disabled">← Sebelumnya</span>
            @else
                <a href="{{ $logs->previousPageUrl() }}" class="admin-pagination-link">← Sebelumnya</a>
            @endif

            <span class="admin-pagination-info">Halaman {{ $logs->currentPage() }} dari {{ $logs->lastPage() }}</span>

            @if($logs->hasMorePages())
                <a href="{{ $logs->nextPageUrl() }}" class="admin-pagination-link">Berikutnya →</a>
            @else
                <span class="admin-pagination-link admin-pagination-disabled">Berikutnya →</span>
            @endif
        </div>
    @endif

    <script>
        (function () {
            var openBtn = document.getElementById('openDeleteLogModal');
            var closeBtn = document.getElementById('closeDeleteLogModal');
            var overlay = document.getElementById('deleteLogModalOverlay');

            openBtn.addEventListener('click', function () {
                overlay.classList.add('open');
            });
            closeBtn.addEventListener('click', function () {
                overlay.classList.remove('open');
            });
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) {
                    overlay.classList.remove('open');
                }
            });
        })();
    </script>

@endsection
