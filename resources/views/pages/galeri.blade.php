@extends('layouts.app')

@section('title', 'Galeri: Fasilitas & Kegiatan')

@section('content')

    <div class="page-header">
        <div class="wrap">
            <span class="eyebrow" style="color:var(--accent);">Galeri</span>
            <h1>Fasilitas &amp; Bengkel Praktik</h1>
            <p>Galeri laboratorium dan bengkel praktik yang digunakan siswa TKRO untuk mengasah kompetensi secara langsung.</p>
        </div>
    </div>

    <section class="section">
        <div class="wrap">
            <div class="grid grid-3">
                @forelse($fasilitas as $item)
                    <div class="photo-card">
                        @if(!empty($item->gambar))
                            <img class="thumb-img" src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_fasilitas }}">
                        @else
                            <div class="thumb">Foto {{ $item->nama_fasilitas }}</div>
                        @endif
                        <div class="body">
                            @if($item->jenis)
                                <span class="jenis">{{ $item->jenis }}</span>
                            @endif
                            <h3>{{ $item->nama_fasilitas }}</h3>
                            <p>{{ $item->deskripsi }}</p>
                        </div>
                    </div>
                @empty
                    <p>Data fasilitas belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- GALERI KEGIATAN & PRESTASI --}}
    @if($galeriKegiatan->isNotEmpty())
        <section class="section section-alt">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">Dokumentasi</span>
                    <h2>Kegiatan &amp; Prestasi</h2>
                    <p>Momen kegiatan, lomba, dan pencapaian siswa TKRO.</p>
                </div>

                <div class="grid grid-3">
                    @foreach($galeriKegiatan as $item)
                        <div class="photo-card">
                            @if($item->foto_url)
                                <img class="thumb-img" src="{{ $item->foto_url }}" alt="{{ $item->judul }}">
                            @else
                                <div class="thumb">Foto {{ $item->judul }}</div>
                            @endif
                            <div class="body">
                                <h3>{{ $item->judul }}</h3>
                                <p>{{ $item->deskripsi }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
