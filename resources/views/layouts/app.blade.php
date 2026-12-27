<!DOCTYPE html>
<html lang="id">
<head>
    @php
        // Diambil langsung di layout supaya nama sekolah & logo tampil konsisten
        // di semua halaman (navbar, footer) tanpa perlu diteruskan dari tiap controller.
        $siteProfil = \App\Models\Profil::first();
        $namaSekolah = $siteProfil->nama_sekolah ?? null;

        // Dihitung sekali di sini, dipakai bersama untuk <title>, meta description,
        // dan tag Open Graph/Twitter Card supaya tidak duplikasi logika.
        $pageTitle = trim($__env->yieldContent('title', 'TKRO'))
            . ' — ' . ($namaSekolah ? $namaSekolah . ' | ' : '') . 'Teknik Kendaraan Ringan Otomotif';
        $pageDescription = 'Website resmi Jurusan Teknik Kendaraan Ringan Otomotif (TKRO)'
            . ($namaSekolah ? ' ' . $namaSekolah : '') . ' — profil, fasilitas bengkel, dan prospek karir.';
        $ogImage = $siteProfil->logo_url ?? null;
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">

    {{-- Open Graph — dipakai WhatsApp, Facebook, dll saat link ini dibagikan --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:locale" content="id_ID">
    @if($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif

    {{-- Twitter/X Card --}}
    <meta name="twitter:card" content="{{ $ogImage ? 'summary' : 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    @if($ogImage)
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif

    {{-- Favicon (ikon di tab browser) — otomatis pakai logo sekolah yang
         diupload lewat Admin > Profil Sekolah. Kalau belum ada logo, browser
         akan diam-diam memakai favicon bawaan di public/favicon.ico (kalau ada),
         atau tidak menampilkan ikon sama sekali — bukan error. --}}
    @if($ogImage)
        <link rel="icon" href="{{ $ogImage }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="wrap">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark {{ $siteProfil && $siteProfil->logo_url ? 'brand-mark--logo' : '' }}">
                    @if($siteProfil && $siteProfil->logo_url)
                        <img src="{{ $siteProfil->logo_url }}" alt="Logo {{ $namaSekolah ?? 'Sekolah' }}">
                    @else
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1.08-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1.08 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/>
                        </svg>
                    @endif
                </span>
                <span>
                    TKRO
                    <small>
                        @if($namaSekolah){{ $namaSekolah }} — @endif Teknik Kendaraan Ringan Otomotif
                    </small>
                </span>
            </a>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Profil</a></li>
                <li><a href="{{ route('galeri') }}" class="{{ request()->routeIs('galeri') ? 'active' : '' }}">Galeri</a></li>
                <li><a href="{{ route('karir') }}" class="{{ request()->routeIs('karir') ? 'active' : '' }}">Karir</a></li>
                <li><a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a></li>
                @if($siteProfil && $siteProfil->url_berita)
                    <li><a href="{{ $siteProfil->url_berita }}" target="_blank" rel="noopener noreferrer">Berita ↗</a></li>
                @endif
            </ul>

            <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="mobileMenu">
                <span></span><span></span><span></span>
            </button>
        </div>

        <div class="mobile-menu" id="mobileMenu">
            <ul>
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Profil</a></li>
                <li><a href="{{ route('galeri') }}" class="{{ request()->routeIs('galeri') ? 'active' : '' }}">Galeri</a></li>
                <li><a href="{{ route('karir') }}" class="{{ request()->routeIs('karir') ? 'active' : '' }}">Karir</a></li>
                <li><a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a></li>
                @if($siteProfil && $siteProfil->url_berita)
                    <li><a href="{{ $siteProfil->url_berita }}" target="_blank" rel="noopener noreferrer">Berita ↗</a></li>
                @endif
            </ul>
        </div>
    </nav>

    <script>
        (function () {
            var toggle = document.getElementById('navToggle');
            var menu = document.getElementById('mobileMenu');

            toggle.addEventListener('click', function () {
                var isOpen = menu.classList.toggle('open');
                toggle.classList.toggle('active', isOpen);
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                document.body.classList.toggle('menu-open', isOpen);
            });

            // Tutup menu otomatis saat salah satu link diklik
            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    menu.classList.remove('open');
                    toggle.classList.remove('active');
                    toggle.setAttribute('aria-expanded', 'false');
                    document.body.classList.remove('menu-open');
                });
            });
        })();
    </script>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="wrap">
            <div>{{ $namaSekolah ? $namaSekolah . ' — ' : '' }}TKRO — TEKNIK KENDARAAN RINGAN OTOMOTIF &copy; {{ date('Y') }}</div>
            <div class="foot-links">
                <a href="{{ route('home') }}">Profil</a>
                <a href="{{ route('galeri') }}">Galeri</a>
                <a href="{{ route('karir') }}">Karir</a>
                <a href="{{ route('kontak') }}">Kontak</a>
                @if($siteProfil && $siteProfil->url_berita)
                    <a href="{{ $siteProfil->url_berita }}" target="_blank" rel="noopener noreferrer">Berita ↗</a>
                @endif
            </div>
        </div>
    </footer>

</body>
</html>
