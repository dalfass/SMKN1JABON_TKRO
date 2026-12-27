@extends('layouts.app')

@section('title', 'Prospek Kerja & Peluang Karir')

@php
    $profesiIconMap = [
        'wrench' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        'clipboard' => '<rect x="8" y="2" width="8" height="4" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="15" y2="16"/>',
        'zap' => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
        'check' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        'shopping-bag' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'grid' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'briefcase' => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
    ];
@endphp

@section('content')

    <div class="page-header">
        <div class="wrap">
            <span class="eyebrow" style="color:var(--accent);">Lulus Lalu Ke Mana</span>
            <h1>Prospek Kerja &amp; Peluang Karir</h1>
            <p>Jenis pekerjaan konkret yang dapat diisi oleh alumni jurusan Teknik Kendaraan Ringan Otomotif.</p>
        </div>
    </div>

    <section class="section">
        <div class="wrap">
            <div class="grid grid-3">
                @forelse($profesis as $profesi)
                    <div class="card-plate">
                        <span class="rivet-tl"></span><span class="rivet-tr"></span>
                        <span class="tag profesi-tag">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $profesiIconMap[$profesi->icon] ?? $profesiIconMap['briefcase'] !!}</svg>
                            Profesi
                        </span>
                        <h3>{{ $profesi->nama_profesi }}</h3>
                        <p>{{ $profesi->deskripsi }}</p>
                    </div>
                @empty
                    <p>Data profesi belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- TESTIMONI ALUMNI --}}
    @if($testimonis->isNotEmpty())
        <section class="section section-dark">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">Kata Mereka</span>
                    <h2>Testimoni Alumni</h2>
                    <p>Cerita langsung dari alumni yang sudah terjun ke dunia kerja.</p>
                </div>

                <div class="grid grid-3">
                    @foreach($testimonis as $testimoni)
                        <div class="card-plate testimoni-card">
                            <span class="rivet-tl"></span><span class="rivet-tr"></span>

                            <div class="testimoni-head">
                                @if($testimoni->foto_url)
                                    <img src="{{ $testimoni->foto_url }}" alt="{{ $testimoni->nama }}" class="testimoni-avatar">
                                @else
                                    <div class="testimoni-avatar testimoni-avatar-fallback">
                                        {{ Str::of($testimoni->nama)->explode(' ')->take(2)->map(fn($w) => mb_substr($w,0,1))->implode('') }}
                                    </div>
                                @endif
                                <div>
                                    <h3>{{ $testimoni->nama }}</h3>
                                    <span class="testimoni-meta">
                                        @if($testimoni->tahun_lulus)Lulusan {{ $testimoni->tahun_lulus }}@endif
                                        @if($testimoni->profesi_sekarang) — {{ $testimoni->profesi_sekarang }}@endif
                                    </span>
                                </div>
                            </div>

                            <p class="testimoni-quote">&ldquo;{{ $testimoni->isi }}&rdquo;</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
