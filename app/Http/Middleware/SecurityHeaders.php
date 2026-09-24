<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Tambahkan header keamanan dasar ke setiap response.
     *
     * - X-Frame-Options: mencegah situs ini ditaruh dalam <iframe> di domain
     *   lain (proteksi clickjacking).
     * - X-Content-Type-Options: mencegah browser "menebak" tipe file
     *   (proteksi MIME-sniffing).
     * - Referrer-Policy: batasi informasi referrer yang dikirim ke situs lain.
     * - Permissions-Policy: matikan akses kamera/mikrofon/lokasi yang memang
     *   tidak dipakai situs ini.
     * - Content-Security-Policy: batasi sumber script/style/font/gambar/iframe
     *   yang boleh dimuat. Disesuaikan supaya tetap mengizinkan Google Fonts
     *   dan Google Maps embed yang dipakai situs ini, serta script inline
     *   (hamburger menu & countdown login) yang belum memakai nonce.
     * - Strict-Transport-Security (HSTS): memaksa browser selalu pakai HTTPS
     *   untuk situs ini ke depannya. Hanya dikirim kalau request-nya memang
     *   sudah lewat HTTPS — aman dikirim terus, browser otomatis mengabaikan
     *   header ini kalau situsnya masih diakses lewat HTTP biasa (localhost).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $response->headers->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline'",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' https://fonts.gstatic.com",
            "img-src 'self' data: https:",
            "frame-src https://www.google.com https://maps.google.com https://*.google.com",
            "connect-src 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]));

        return $response;
    }
}
