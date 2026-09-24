<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /** Maksimal percobaan login gagal sebelum dikunci sementara. */
    private const MAX_ATTEMPTS = 5;

    /** Lama penguncian penuh (detik) begitu limit tercapai. */
    private const LOCKOUT_SECONDS = 60;

    public function create()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function store(Request $request)
    {
        // Honeypot anti-bot: field ini tidak pernah diisi manusia (disembunyikan
        // lewat CSS), jadi kalau terisi, ini hampir pasti bot spam. Ditolak diam-diam
        // dengan pesan generik yang sama seperti login gagal biasa, supaya bot tidak
        // tahu ada mekanisme honeypot di baliknya.
        if (filled($request->input('website_url'))) {
            ActivityLog::record('Percobaan login ditolak (terdeteksi bot via honeypot).');

            return back()->withErrors([
                'username' => 'Username atau password tidak cocok.',
            ])->onlyInput('username');
        }

        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if ($lockoutResponse = $this->lockoutResponseIfLocked($request)) {
            return $lockoutResponse;
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($this->throttleKey($request));
            Cache::forget($this->lockoutKey($request));
            $request->session()->regenerate();
            ActivityLog::record('Login ke panel admin.');

            return redirect()->intended(route('admin.dashboard'));
        }

        // Hitung percobaan gagal (jendela ini hanya dipakai untuk menghitung
        // "sisa percobaan", bukan untuk menentukan lama penguncian).
        RateLimiter::hit($this->throttleKey($request), self::LOCKOUT_SECONDS);
        $attempts = RateLimiter::attempts($this->throttleKey($request));

        if ($attempts >= self::MAX_ATTEMPTS) {
            // Begitu limit tercapai, mulai penguncian PENUH dari saat ini juga
            // (bukan sisa jendela dari percobaan pertama).
            Cache::put(
                $this->lockoutKey($request),
                now()->addSeconds(self::LOCKOUT_SECONDS),
                self::LOCKOUT_SECONDS
            );

            // Reset penghitung supaya setelah masa kunci habis, hitungan
            // percobaan mulai dari 0 lagi.
            RateLimiter::clear($this->throttleKey($request));

            return back()
                ->withErrors(['username' => 'Terlalu banyak percobaan login. Coba lagi dalam ' . self::LOCKOUT_SECONDS . ' detik.'])
                ->onlyInput('username')
                ->with('lockout_seconds', self::LOCKOUT_SECONDS);
        }

        $remaining = self::MAX_ATTEMPTS - $attempts;

        return back()->withErrors([
            'username' => "Username atau password tidak cocok. Sisa percobaan: {$remaining}.",
        ])->onlyInput('username');
    }

    public function destroy(Request $request)
    {
        ActivityLog::record('Logout dari panel admin.');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Kalau kombinasi username + IP ini sedang dalam masa penguncian, kembalikan
     * response redirect berisi pesan + sisa detiknya. Kalau tidak, null.
     */
    private function lockoutResponseIfLocked(Request $request): ?RedirectResponse
    {
        $lockedUntil = Cache::get($this->lockoutKey($request));

        if ($lockedUntil && now()->lt($lockedUntil)) {
            $seconds = (int) ceil(now()->diffInSeconds($lockedUntil));

            return back()
                ->withErrors(['username' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik."])
                ->onlyInput('username')
                ->with('lockout_seconds', $seconds);
        }

        return null;
    }

    private function throttleKey(Request $request): string
    {
        return Str::lower((string) $request->input('username')) . '|' . $request->ip();
    }

    private function lockoutKey(Request $request): string
    {
        return 'login_lockout:' . $this->throttleKey($request);
    }
}
