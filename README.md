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
- **Karir** — daftar profesi yang bisa diisi lulusan, dilengkapi testimoni alumni
- **Kontak** — WhatsApp, telepon, email, Instagram, YouTube, alamat lengkap dengan
  peta lokasi (Google Maps embed)
- Desain responsif (termasuk menu hamburger di layar HP), dengan tema visual
  "Spec Plate" — kartu bersudut riveted dan palet warna bengkel

**Panel admin** (`/admin`, login dulu lewat URL khusus — lihat bagian "Kredensial Admin
Default" di bawah):
- CRUD penuh untuk semua konten publik di atas (guru, fasilitas, profesi, kontak,
  testimoni, galeri kegiatan, visi/misi/tujuan, identitas sekolah)
- Upload foto/gambar dengan validasi format aman (JPG/PNG/WebP saja, SVG diblokir)
- URL halaman login disamarkan (bukan `/login`) + honeypot anti-bot, supaya lebih
  sulit ditemukan bot/orang iseng yang menebak-nebak alamat umum
- Login dengan rate limiting (kunci otomatis setelah 5x percobaan gagal) dan
  penampil hitung mundur
- Ganti password otomatis mengeluarkan sesi di perangkat lain, wajib huruf
  besar+kecil+angka
- **Log Aktivitas** — mencatat semua login/logout dan perubahan data, bisa difilter
  per rentang tanggal dan dibersihkan manual kalau sudah terlalu banyak
- Dashboard dengan ringkasan data, checklist kelengkapan konten, dan aksi cepat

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

### Checklist Sebelum Situs Online ke Publik

- [ ] `APP_DEBUG=false` di `.env`
- [ ] `APP_URL` di `.env` sudah sesuai domain sungguhan
- [ ] `APP_KEY` sudah di-generate (`php artisan key:generate`)
- [ ] Kredensial database produksi sudah benar di `.env`
- [ ] `php artisan migrate --seed` sudah dijalankan (sekali saja)
- [ ] `php artisan storage:link` sudah dijalankan
- [ ] Folder `storage/` dan `bootstrap/cache/` bisa ditulis web server
- [ ] Middleware `SecurityHeaders` sudah didaftarkan di `bootstrap/app.php`
- [ ] HTTPS (SSL certificate) sudah aktif
- [ ] **Password admin default sudah diganti**
- [ ] File `.env` tidak ter-upload ke folder publik atau ter-commit ke Git
- [ ] Backup database berkala sudah disiapkan (cron job `mysqldump`, atau fitur
      backup dari panel hosting)

### Referensi URL

| Halaman | URL |
|---|---|
| Beranda / Profil | `/` |
| Galeri | `/galeri` |
| Karir | `/karir` |
| Kontak | `/kontak` |
| Login Admin | `/login` |
| Dashboard Admin | `/admin` |
| robots.txt (SEO) | `/robots.txt` |
| sitemap.xml (SEO) | `/sitemap.xml` |

> `robots.txt` dan `sitemap.xml` dibuat **dinamis** lewat route Laravel (bukan file
> statis), jadi otomatis menyesuaikan domain sungguhan begitu `APP_URL` di `.env`
> diisi — tidak perlu diedit manual. Kalau di folder `public/` ternyata sudah ada
> file `robots.txt` fisik dari instalasi lain, hapus dulu file itu supaya route
> dinamis ini yang dipakai.

### Struktur Database

Tabel utama: `gurus`, `fasilitas`, `profesis`, `kontaks`, `profils` (identitas
sekolah + visi/tujuan), `misis`, `tujuans`, `testimonis`, `galeri_kegiatans`,
`activity_logs`, plus tabel bawaan Laravel (`users`, `sessions`, `cache`, dll).

### Kontak Teknis

Kalau ada error atau pertanyaan teknis spesifik yang tidak terjawab di dokumen ini,
silakan hubungi kembali pihak yang menyerahkan proyek ini.
