<!DOCTYPE html>
<html lang="id">
<head>
    @php
        $siteProfil = \App\Models\Profil::first();
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — TKRO</title>
    @if($siteProfil && $siteProfil->logo_url)
        <link rel="icon" href="{{ $siteProfil->logo_url }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-body">

    <div class="login-card">
        <span class="rivet-tl"></span><span class="rivet-tr"></span>
        <span class="rivet-bl"></span><span class="rivet-br"></span>

        <div class="login-brand">
            <span class="brand-mark">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1.08-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1.08 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/>
                </svg>
            </span>
            <div>
                <div class="login-title">TKRO Admin</div>
                <div class="login-sub">Panel Kelola Konten Jurusan</div>
            </div>
        </div>

        @php
            $lockoutSeconds = session('lockout_seconds');
            $isLockoutError = $errors->has('username') && str_contains($errors->first('username'), 'Terlalu banyak');
        @endphp

        @if($isLockoutError && $lockoutSeconds)
            <div class="admin-alert admin-alert-error" id="lockoutAlert">
                Terlalu banyak percobaan login. Coba lagi dalam <strong id="lockoutSeconds">{{ $lockoutSeconds }}</strong> detik.
            </div>
        @elseif($errors->any())
            <div class="admin-alert admin-alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            {{-- Honeypot anti-bot: field ini disembunyikan dari manusia lewat CSS,
                 tapi bot spam biasanya otomatis mengisi field seperti ini. Kalau
                 terisi, permintaan login ditolak diam-diam di server. --}}
            <div class="hp-field" aria-hidden="true">
                <label for="website_url">Website</label>
                <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
            </div>

            <label class="admin-label">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" class="admin-input" required autofocus autocapitalize="none" autocorrect="off" spellcheck="false">

            @include('partials.password-field', ['name' => 'password', 'id' => 'loginPassword', 'label' => 'Password'])

            <label class="admin-checkbox">
                <input type="checkbox" name="remember">
                <span>Ingat saya</span>
            </label>

            <button type="submit" class="btn btn-accent" id="loginSubmit" style="width:100%; justify-content:center; margin-top:8px;">Masuk</button>
        </form>

        <a href="{{ route('home') }}" class="login-back-link">← Kembali ke Website</a>
    </div>

    <script>
        document.querySelectorAll('.password-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                var isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';
                btn.querySelector('.icon-eye').style.display = isHidden ? 'none' : 'inline-block';
                btn.querySelector('.icon-eye-off').style.display = isHidden ? 'inline-block' : 'none';
                btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });
    </script>

    @if($isLockoutError && $lockoutSeconds)
        <script>
            (function () {
                var seconds = {{ (int) $lockoutSeconds }};
                var secondsEl = document.getElementById('lockoutSeconds');
                var alertBox = document.getElementById('lockoutAlert');
                var submitBtn = document.getElementById('loginSubmit');

                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.5';
                submitBtn.style.cursor = 'not-allowed';

                var timer = setInterval(function () {
                    seconds--;

                    if (seconds <= 0) {
                        clearInterval(timer);
                        alertBox.textContent = 'Waktu tunggu selesai — silakan coba masuk lagi.';
                        alertBox.classList.remove('admin-alert-error');
                        alertBox.classList.add('admin-alert-success');
                        submitBtn.disabled = false;
                        submitBtn.style.opacity = '';
                        submitBtn.style.cursor = '';
                    } else {
                        secondsEl.textContent = seconds;
                    }
                }, 1000);
            })();
        </script>
    @endif

</body>
</html>
