@extends('layouts.app')

@section('title', 'Prospek Kerja & Peluang Karir')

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
                        <span class="tag">{{ $profesi->icon }} Profesi</span>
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
