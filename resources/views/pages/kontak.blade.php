@extends('layouts.app')

@section('title', 'Kontak')

@php
    $iconMap = [
        'whatsapp' => '💬',
        'telepon' => '📞',
        'email' => '✉️',
        'instagram' => '📷',
        'youtube' => '▶️',
        'alamat' => '📍',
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
                                <div class="kontak-icon">{{ $iconMap[$kontak->jenis] ?? '🔗' }}</div>
                                <div>
                                    <div class="lbl">{{ $kontak->label }}</div>
                                    <div class="val">{{ $kontak->value }}</div>
                                </div>
                            </a>
                        @else
                            <div class="card-plate kontak-card">
                                <span class="rivet-tl"></span><span class="rivet-tr"></span>
                                <div class="kontak-icon">{{ $iconMap[$kontak->jenis] ?? '🔗' }}</div>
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
                        src="https://www.google.com/maps?q={{ urlencode($kontaks['alamat'][0]->value) }}&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </section>
    @endif

@endsection
