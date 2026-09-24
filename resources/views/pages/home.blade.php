@extends('layouts.app')

@section('title', 'Profil Jurusan')

@section('content')

    {{-- HERO / ID PLATE --}}
    <section class="hero">
        <div class="wrap">
            <div>
                <span class="eyebrow">Program Keahlian</span>
                <h1>Teknik Kendaraan<br><span>Ringan Otomotif</span></h1>
                <p class="lead">
                    Mencetak teknisi otomotif yang kompeten di bidang perawatan, perbaikan, dan
                    diagnosa kendaraan ringan — dibekali praktik langsung di bengkel standar industri
                    dan sertifikasi kompetensi yang diakui dunia kerja.
                </p>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('galeri') }}" class="btn btn-accent">Galeri Bengkel</a>
                    <a href="{{ route('karir') }}" class="btn btn-outline">Prospek Karir</a>
                </div>
            </div>

            <div class="plate">
                <span class="rivet-tl"></span><span class="rivet-tr"></span>
                <span class="rivet-bl"></span><span class="rivet-br"></span>
                <div class="plate-title">Nameplate Jurusan</div>
                <div class="spec-row"><span class="k">Kode Kompetensi</span><span class="v">TKRO</span></div>
                <div class="spec-row"><span class="k">Jenjang</span><span class="v">SMK — 3 Tahun</span></div>
                <div class="spec-row"><span class="k">Unit Bengkel</span><span class="v">4 Unit Praktik</span></div>
                <div class="spec-row"><span class="k">Kaprog Aktif</span><span class="v">{{ $kaprog->nama ?? '—' }}</span></div>
                <div class="spec-row"><span class="k">Status</span><span class="v">Terakreditasi A</span></div>
            </div>
        </div>
    </section>

    {{-- DESKRIPSI JURUSAN --}}
    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Tentang Jurusan</span>
                <h2>Deskripsi &amp; Keunggulan</h2>
                <p>
                    Jurusan Teknik Kendaraan Ringan Otomotif (TKRO) membekali siswa dengan kompetensi
                    perawatan dan perbaikan kendaraan ringan — mulai dari sistem mesin, sasis dan
                    pemindah tenaga, hingga kelistrikan dan sistem injeksi elektronik (EFI).
                </p>
            </div>
            <div class="grid grid-3">
                <div class="card-plate">
                    <span class="rivet-tl"></span><span class="rivet-tr"></span>
                    <span class="tag">Bidang Keahlian</span>
                    <h3>Teknologi &amp; Rekayasa</h3>
                    <p>Fokus pada praktik nyata teknik otomotif dengan standar prosedur kerja bengkel resmi.</p>
                </div>
                <div class="card-plate">
                    <span class="rivet-tl"></span><span class="rivet-tr"></span>
                    <span class="tag">Keunggulan</span>
                    <h3>Praktik Dominan</h3>
                    <p>Porsi praktik lebih besar dari teori, didukung unit kendaraan dan alat sesuai standar industri.</p>
                </div>
                <div class="card-plate">
                    <span class="rivet-tl"></span><span class="rivet-tr"></span>
                    <span class="tag">Arah Pembelajaran</span>
                    <h3>Siap Kerja &amp; Wirausaha</h3>
                    <p>Kurikulum diselaraskan dengan kebutuhan industri otomotif dan peluang membuka usaha bengkel.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- VISI MISI TUJUAN --}}
    <section class="section section-dark">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Arah Pengembangan</span>
                <h2>Visi, Misi &amp; Tujuan</h2>
            </div>

            @if($profil && $profil->visi)
                <div class="card-plate" style="margin-bottom:20px;">
                    <span class="rivet-tl"></span><span class="rivet-tr"></span>
                    <span class="tag">Visi</span>
                    <p>{{ $profil->visi }}</p>
                </div>
            @endif

            <div class="grid grid-2">
                <div class="card-plate">
                    <span class="rivet-tl"></span><span class="rivet-tr"></span>
                    <span class="tag">Misi</span>
                    <ol class="numbered-list">
                        @forelse($misis as $index => $misi)
                            <li><span class="num">{{ $index + 1 }}</span><p>{{ $misi->teks }}</p></li>
                        @empty
                            <li><p>Data misi belum tersedia.</p></li>
                        @endforelse
                    </ol>
                </div>

                <div class="card-plate">
                    <span class="rivet-tl"></span><span class="rivet-tr"></span>
                    <span class="tag">Tujuan</span>
                    @if($profil && $profil->tujuan_intro)
                        <p style="margin-bottom:14px;">{{ $profil->tujuan_intro }}</p>
                    @endif
                    <ol class="numbered-list">
                        @forelse($tujuans as $index => $tujuan)
                            <li><span class="num">{{ $index + 1 }}</span><p>{{ $tujuan->teks }}</p></li>
                        @empty
                            <li><p>Data tujuan belum tersedia.</p></li>
                        @endforelse
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- STRUKTUR ORGANISASI --}}
    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Sumber Daya Pengajar</span>
                <h2>Struktur Organisasi</h2>
                <p>Kepala Program Keahlian beserta jajaran guru dan instruktur pengajar TKRO.</p>
            </div>

            @if($kaprog)
                <div style="max-width:320px; margin-bottom:28px;">
                    <div class="person-card">
                        @if($kaprog->foto_url)
                            <img class="person-avatar" src="{{ $kaprog->foto_url }}" alt="{{ $kaprog->nama }}">
                        @else
                            <div class="person-avatar">{{ Str::of($kaprog->nama)->explode(' ')->take(2)->map(fn($w) => mb_substr($w,0,1))->implode('') }}</div>
                        @endif
                        <span class="kaprog-badge">Kepala Program Keahlian</span>
                        <h3>{{ $kaprog->nama }}</h3>
                    </div>
                </div>
            @endif

            <div class="grid grid-4">
                @forelse($instrukturs as $guru)
                    <div class="person-card">
                        @if($guru->foto_url)
                            <img class="person-avatar" src="{{ $guru->foto_url }}" alt="{{ $guru->nama }}">
                        @else
                            <div class="person-avatar">{{ Str::of($guru->nama)->explode(' ')->take(2)->map(fn($w) => mb_substr($w,0,1))->implode('') }}</div>
                        @endif
                        <div class="role">{{ $guru->jabatan }}</div>
                        <h3>{{ $guru->nama }}</h3>
                    </div>
                @empty
                    <p>Data guru belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

@endsection
