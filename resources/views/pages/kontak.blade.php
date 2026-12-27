@extends('layouts.app')

@section('title', 'Kontak')

@php
    $iconMap = [
        'whatsapp' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
        'telepon' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'email' => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
        'instagram' => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
        'youtube' => '<polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>',
        'alamat' => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
    ];

    // Bangun link yang bisa langsung diklik/tap sesuai jenis kontak
    $buildLink = function ($kontak) {
        $digits = preg_replace('/[^0-9]/', '', $kontak->value);
        return match ($kontak->jenis) {
            'whatsapp' => 'https://wa.me/' . $digits,
            'telepon' => 'tel:' . $digits,
            'email' => 'mailto:' . $kontak->value,
            'instagram', 'youtube' => $kontak->value,
            default => null,
        };
    };
@endphp

@section('content')

    <div class="page-header">
        <div class="wrap">
            <span class="eyebrow" style="color:var(--accent);">Hubungi Kami</span>
            <h1>Kontak Jurusan TKRO</h1>
            <p>Butuh informasi lebih lanjut seputar PPDB, program keahlian, atau kunjungan bengkel? Hubungi kami melalui kanal berikut.</p>
        </div>
    </div>

    <section class="section">
        <div class="wrap">
            <div class="grid grid-3">
                @forelse($kontaks as $jenis => $items)
                    @foreach($items as $kontak)
                        @php $link = $buildLink($kontak); @endphp

                        @if($link)
                            <a href="{{ $link }}" target="_blank" rel="noopener" class="card-plate kontak-card kontak-clickable">
                                <span class="rivet-tl"></span><span class="rivet-tr"></span>
                                <div class="kontak-icon">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $iconMap[$kontak->jenis] ?? $iconMap['alamat'] !!}</svg>
                                </div>
                                <div>
                                    <div class="lbl">{{ $kontak->label }}</div>
                                    <div class="val">{{ $kontak->value }}</div>
                                </div>
                            </a>
                        @else
                            <div class="card-plate kontak-card">
                                <span class="rivet-tl"></span><span class="rivet-tr"></span>
                                <div class="kontak-icon">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $iconMap[$kontak->jenis] ?? $iconMap['alamat'] !!}</svg>
                                </div>
                                <div>
                                    <div class="lbl">{{ $kontak->label }}</div>
                                    <div class="val">{{ $kontak->value }}</div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @empty
                    <p>Data kontak belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if(!empty($kontaks['alamat']))
        <section class="section section-alt">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">Lokasi</span>
                    <h2>Peta Lokasi Bengkel</h2>
                </div>
                <div class="map-embed">
                    <iframe
                        src="https://maps.google.com/maps?q=SMKN%201%20Jabon%20Sidoarjo&t=&z=15&ie=UTF8&iwloc=&output=embed{{ urlencode($kontaks['alamat'][0]->value) }}&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </section>
    @endif

@endsection
