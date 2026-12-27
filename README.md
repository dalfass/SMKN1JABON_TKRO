# Website Jurusan TKRO (Teknik Kendaraan Ringan Otomotif)

## Tentang Website

Website profil resmi untuk Jurusan/Kompetensi Keahlian Teknik Kendaraan Ringan
Otomotif (TKRO), dibangun dengan **Laravel**. Seluruh konten bisa dikelola sendiri
lewat panel admin tanpa perlu sentuh kode sama sekali.

### Fitur Utama

**Halaman publik:**
- **Profil** — deskripsi jurusan, identitas sekolah (nama & logo), Visi/Misi/Tujuan,
  serta struktur organisasi (Kepala Program Keahlian & jajaran guru/instruktur)
- **Galeri** — foto fasilitas/bengkel praktik, digabung dengan galeri kegiatan & prestasi
- **Karir** — daftar profesi yang bisa diisi lulusan (ikon SVG yang dipilih dari
  dropdown di admin), dilengkapi testimoni alumni
- **Kontak** — WhatsApp, telepon, email, Instagram, YouTube, alamat lengkap dengan
  peta lokasi (Google Maps embed); WhatsApp/telepon/email bisa langsung diklik
- Link **"Berita ↗"** di navbar/footer yang mengarah ke halaman berita situs sekolah
  utama (muncul otomatis kalau URL-nya diisi di admin, menu Profil Sekolah)
- Logo sekolah yang diupload dipakai juga sebagai **favicon** (ikon tab browser) dan
  gambar pratinjau saat link situs dibagikan (WhatsApp/Facebook, lewat tag Open Graph)
- SEO dasar: `robots.txt` dan `sitemap.xml` dinamis
- Halaman error kustom (404, 403, 419, 500, 503) dengan tema yang sama dengan situs
  (tampil saat `APP_DEBUG=false`)
- Desain responsif (termasuk menu hamburger di layar HP), dengan tema visual
  "Spec Plate" — kartu bersudut riveted dan palet warna bengkel

**Panel admin** (`/admin`, login dulu lewat URL khusus — lihat bagian "Kredensial Admin
Default" di bawah):
- CRUD penuh untuk semua konten publik di atas (guru, fasilitas, profesi, kontak,
  testimoni, galeri kegiatan, visi/misi/tujuan, identitas sekolah)
- Upload foto/gambar dengan validasi format, ukuran file, **dan dimensi piksel**
  (JPG/PNG/WebP saja, SVG diblokir). Batasnya:

  | Jenis upload | Ukuran file | Dimensi maksimal |
  |---|---|---|
  | Foto guru | 2 MB | 3000×4000 px |
  | Gambar fasilitas | 4 MB | 4000×4000 px |
  | Foto testimoni | 2 MB | 3000×3000 px |
  | Foto galeri kegiatan | 4 MB | 4000×4000 px |
  | Logo sekolah | 1 MB | 2000×2000 px |

- URL halaman login disamarkan (bukan `/login`) + honeypot anti-bot, supaya lebih
  sulit ditemukan bot/orang iseng yang menebak-nebak alamat umum
- Login memakai **username** (bukan email), dengan rate limiting (kunci otomatis
  60 detik setelah 5x percobaan gagal) dan penampil hitung mundur
- Ganti password otomatis mengeluarkan sesi di perangkat lain, wajib huruf
  besar+kecil+angka
- **Log Aktivitas** — mencatat semua login/logout dan perubahan data, bisa difilter
  per rentang tanggal dan dibersihkan manual (hapus log lama berdasarkan umur) kalau
  sudah terlalu banyak
- Dashboard dengan ringkasan jumlah data, daftar **kelengkapan data yang masih
  kurang** (item yang sudah lengkap otomatis disembunyikan), aksi cepat, dan
  aktivitas terbaru

### Teknologi

- **Laravel** (PHP framework) — Eloquent ORM, Query Builder, Migration, Model, Auth
  session-based, custom middleware (security headers)
- **MySQL/MariaDB** sebagai database
- Blade templating, vanilla JavaScript (tanpa framework frontend tambahan)
- Google Fonts (Oswald, Inter, IBM Plex Mono) & Google Maps embed

---

## 📋 Untuk Tim IT Sekolah (Ringkasan Serah Terima)

Bagian ini berisi semua yang perlu diketahui untuk meng-online-kan situs ini ke
server produksi.

### Kebutuhan Server

- PHP **8.2** atau lebih baru, dengan ekstensi standar Laravel (mbstring, openssl,
  pdo, tokenizer, xml, ctype, json, bcmath, fileinfo, gd/imagick untuk upload gambar)
- MySQL atau MariaDB
- Composer
- Web server (Apache/Nginx) dengan document root mengarah ke folder **`public/`**
  milik Laravel — **bukan** ke root proyek
- Disarankan HTTPS aktif (SSL certificate)

### Langkah Instalasi

```bash
# 1. Masuk ke folder proyek, install dependency PHP
composer install

# 2. Salin file konfigurasi environment, lalu sesuaikan isinya
cp .env.example .env
php artisan key:generate
```

Edit `.env`, sesuaikan minimal bagian berikut:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-situs-sekolah.sch.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=user_database
DB_PASSWORD=password_database
```

```bash
# 3. Buat struktur tabel database + isi data contoh awal (HANYA SEKALI, saat instalasi pertama)
php artisan migrate --seed

# 4. Buat symbolic link storage (wajib, supaya foto/gambar upload bisa tampil)
php artisan storage:link

# 5. Pastikan folder ini bisa ditulis oleh web server
chmod -R 775 storage bootstrap/cache
```

⚠️ **Wajib:** daftarkan middleware keamanan bawaan proyek ini. Buka `bootstrap/app.php`,
cari bagian `->withMiddleware(function (Middleware $middleware) {`, lalu tambahkan baris
ini di dalamnya:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
})
```

Kalau blok `->withMiddleware(...)` belum ada sama sekali, tambahkan persis sebelum
`->create();` di akhir file. Middleware ini menambahkan header keamanan `X-Frame-Options`,
`Content-Security-Policy`, `Strict-Transport-Security` (HSTS), dan lainnya.

### ⚠️ Wajib: tambahkan `username` ke `$fillable` model User

Login admin memakai **username**, bukan email. Buka `app/Models/User.php` (file bawaan
skeleton Laravel, tidak ikut ter-copy dari paket ini), lalu tambahkan `'username'` ke
array `$fillable`:

```php
protected $fillable = [
    'name',
    'username',
    'email',
    'password',
];
```

### Kredensial Admin Default — ⚠️ WAJIB DIGANTI

```
URL Login : https://[domain-situs]/gerbang-tkro-2026
Username  : admintkro2026
Password  : tkro12345
```

**Ganti password ini segera** setelah login pertama kali di server produksi, lewat
menu **Ubah Password** di sidebar admin. (Kolom email tetap tersimpan di database untuk
keperluan lain, tapi login hanya memakai username + password.)

Password baru wajib **minimal 8 karakter, mengandung huruf besar, huruf kecil, dan
angka** (divalidasi otomatis lewat form Ubah Password). Aturan ini tidak berlaku untuk
password default di atas karena dibuat lewat seeder, bukan lewat form — begitu diganti
lewat form, aturan ini langsung berlaku.

Kalau nanti admin lupa password dan tidak bisa reset lewat UI (fitur reset password
via email belum tersedia), cara resetnya lewat command line di server:

```bash
php artisan tinker
>>> $u = App\Models\User::where('username', 'admintkro2026')->first();
>>> $u->password = Hash::make('password_baru_di_sini');
>>> $u->save();
>>> exit
```

### Mengubah URL Login

URL halaman login sengaja bukan `/login` supaya tidak mudah ditebak bot. Untuk
menggantinya, buka `routes/web.php` dan ubah teks `/gerbang-tkro-2026` pada **2 baris**
di bagian "Autentikasi Admin" (satu `Route::get`, satu `Route::post`) menjadi alamat
yang diinginkan. Nama route-nya (`login`) tidak perlu diubah, jadi semua link lain di
kode ikut menyesuaikan otomatis. Setelah diganti, beri tahu semua admin alamat barunya.

### Durasi Sesi Login (opsional, disarankan)

Secara default sesi login admin bertahan 120 menit tanpa aktivitas. Untuk panel admin,
durasi yang lebih pendek lebih aman. Di `.env`, ubah:

```env
SESSION_LIFETIME=30
```

(30 menit, atau angka lain sesuai kebutuhan), lalu jalankan `php artisan config:clear`.

### Mengelola Konten Setelah Online

Semua konten (guru, fasilitas, galeri, testimoni, kontak, visi/misi/tujuan, identitas
sekolah) dikelola lewat panel admin — **tidak perlu edit database manual** untuk
penggunaan sehari-hari. Seeder (`database/seeders/`) hanya dipakai untuk data contoh
awal saat instalasi pertama kali.

Kalau suatu saat perlu menambah migration/fitur baru dan hanya ingin mengisi data
seeder yang baru (tanpa reset semua data yang sudah ada), **jangan** jalankan
`migrate --seed` ulang (itu akan menjalankan ulang SEMUA seeder). Cukup:

```bash
php artisan migrate
php artisan db:seed --class=NamaSeederBaru
```

**Memperbarui instalasi yang sudah berjalan:** cukup jalankan `php artisan migrate`
(tanpa `--seed`). Migration yang ada aman dijalankan di database berisi data asli —
misalnya yang menambah kolom `username` di tabel `users`, dan yang mengubah nilai ikon
profesi lama (emoji) menjadi kunci ikon SVG, tanpa menyentuh data lain.

### Checklist Sebelum Situs Online ke Publik

Untuk server produksi, salin `.env.production.example` menjadi `.env` lalu isi nilai
yang bertanda `ISI_`.

**Konfigurasi**
- [ ] `APP_ENV=production` dan `APP_DEBUG=false` di `.env`
- [ ] `APP_URL` di `.env` sudah sesuai domain sungguhan (https)
- [ ] `APP_KEY` sudah di-generate (`php artisan key:generate`)
- [ ] Kredensial database produksi sudah benar di `.env`
- [ ] `LOG_LEVEL=warning` dan `SESSION_LIFETIME=30` (disarankan)
- [ ] `SESSION_SECURE_COOKIE=true` (setelah HTTPS aktif)
- [ ] Document root web server diarahkan ke folder `public/`
- [ ] HTTPS (SSL certificate) sudah aktif

**Instalasi**
- [ ] Middleware `SecurityHeaders` terdaftar di `bootstrap/app.php`
- [ ] `username` ada di `$fillable` pada `app/Models/User.php`
- [ ] Tidak ada file `public/robots.txt` fisik (supaya route dinamis dipakai)
- [ ] `php artisan migrate --seed` sudah dijalankan (sekali saja)
- [ ] `php artisan storage:link` sudah dijalankan
- [ ] Folder `storage/` dan `bootstrap/cache/` bisa ditulis web server
- [ ] (Opsional) `php artisan config:cache` dan `php artisan view:cache`

**Keamanan**
- [ ] **Password admin default (`tkro12345`) sudah diganti** lewat menu Ganti Password
- [ ] `AdminUserSeeder` hanya membuat akun admin jika belum ada, jadi password yang
      sudah diganti tidak ter-reset kalau seeder dijalankan ulang. Tetap hindari
      `migrate --seed` berulang, karena seeder lain akan ikut dijalankan.
- [ ] (Opsional) URL login sudah diganti dari bawaan `/gerbang-tkro-2026`
- [ ] URL login dicatat terpisah (tidak ada link ke halaman login di situs publik)
- [ ] File `.env`, folder `.git`, dan `storage/logs/*.log` tidak ikut ter-upload ke
      folder publik, dan `.env` tidak ter-commit ke Git
- [ ] Backup database berkala sudah disiapkan (cron job `mysqldump`, atau fitur
      backup dari panel hosting)

**Pengecekan akhir**
- [ ] Buka `/`, `/galeri`, `/karir`, `/kontak`, `/robots.txt`, `/sitemap.xml`
- [ ] Login admin, tambah/ubah/hapus satu data contoh, upload satu foto
- [ ] Halaman error bertema muncul untuk URL yang tidak ada (404)

### Referensi URL

| Halaman | URL |
|---|---|
| Beranda / Profil | `/` |
| Galeri | `/galeri` |
| Karir | `/karir` |
| Kontak | `/kontak` |
| Login Admin | `/gerbang-tkro-2026` (disamarkan, bukan `/login`; lihat bagian "Mengubah URL Login") |
| Dashboard Admin | `/admin` (butuh login) |
| robots.txt (SEO) | `/robots.txt` |
| sitemap.xml (SEO) | `/sitemap.xml` |

> `robots.txt` dan `sitemap.xml` dibuat **dinamis** lewat route Laravel (bukan file
> statis), jadi otomatis menyesuaikan domain sungguhan begitu `APP_URL` di `.env`
> diisi — tidak perlu diedit manual. Kalau di folder `public/` ternyata sudah ada
> file `robots.txt` fisik dari instalasi lain, hapus dulu file itu supaya route
> dinamis ini yang dipakai.

> Halaman login tidak ditautkan dari situs publik (footer) dan tidak dicantumkan di
> `robots.txt`, supaya URL login yang disamarkan tidak bocor ke crawler. Simpan URL-nya
> secara terpisah (lihat bagian "Kredensial Admin").

### Struktur Database

Tabel utama: `gurus`, `fasilitas`, `profesis`, `kontaks`, `profils` (identitas
sekolah + visi/tujuan), `misis`, `tujuans`, `testimonis`, `galeri_kegiatans`,
`activity_logs`, plus tabel bawaan Laravel (`users`, `sessions`, `cache`, dll). Tabel
`users` mendapat tambahan kolom `username` (dipakai untuk login) lewat migration
proyek ini.

### Kontak Teknis

Kalau ada error atau pertanyaan teknis spesifik yang tidak terjawab di dokumen ini,
silakan hubungi kembali pihak yang menyerahkan proyek ini.
