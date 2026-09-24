<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasController as AdminFasilitasController;
use App\Http\Controllers\Admin\GaleriKegiatanController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KontakController as AdminKontakController;
use App\Http\Controllers\Admin\MisiController;
use App\Http\Controllers\Admin\ProfesiController as AdminProfesiController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\TestimoniController;
use App\Http\Controllers\Admin\TujuanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Website Jurusan TKRO
|--------------------------------------------------------------------------
*/

// ===== Halaman Publik =====
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');
Route::get('/karir', [PageController::class, 'karir'])->name('karir');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

// ===== Autentikasi Admin =====
// URL login sengaja disamarkan (bukan /login) supaya lebih sulit ditemukan
// bot/orang iseng yang cuma menebak-nebak alamat umum. Nama route tetap
// 'login' supaya semua route('login') di kode lain tidak perlu diubah.
// Ganti '/gerbang-tkro-2026' di 2 baris di bawah ini kapan saja kalau mau.
Route::get('/gerbang-tkro-2026', [LoginController::class, 'create'])->name('login');
Route::post('/gerbang-tkro-2026', [LoginController::class, 'store'])->middleware('throttle:10,1');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// ===== Panel Admin (butuh login) =====
Route::prefix('admin')->name('admin.')->middleware(['auth', 'auth.session'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('guru', GuruController::class)->except(['show'])->parameters(['guru' => 'guru']);
    Route::resource('fasilitas', AdminFasilitasController::class)->except(['show'])->parameters(['fasilitas' => 'fasilitas']);
    Route::resource('profesi', AdminProfesiController::class)->except(['show'])->parameters(['profesi' => 'profesi']);
    Route::resource('kontak', AdminKontakController::class)->except(['show'])->parameters(['kontak' => 'kontak']);
    Route::resource('testimoni', TestimoniController::class)->except(['show'])->parameters(['testimoni' => 'testimoni']);
    Route::resource('galeri', GaleriKegiatanController::class)->except(['show'])->parameters(['galeri' => 'galeri']);

    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::get('/misi/create', [MisiController::class, 'create'])->name('misi.create');
    Route::post('/misi', [MisiController::class, 'store'])->name('misi.store');
    Route::get('/misi/{misi}/edit', [MisiController::class, 'edit'])->name('misi.edit');
    Route::put('/misi/{misi}', [MisiController::class, 'update'])->name('misi.update');
    Route::delete('/misi/{misi}', [MisiController::class, 'destroy'])->name('misi.destroy');

    Route::get('/tujuan/create', [TujuanController::class, 'create'])->name('tujuan.create');
    Route::post('/tujuan', [TujuanController::class, 'store'])->name('tujuan.store');
    Route::get('/tujuan/{tujuan}/edit', [TujuanController::class, 'edit'])->name('tujuan.edit');
    Route::put('/tujuan/{tujuan}', [TujuanController::class, 'update'])->name('tujuan.update');
    Route::delete('/tujuan/{tujuan}', [TujuanController::class, 'destroy'])->name('tujuan.destroy');

    Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('log.index');
    Route::delete('/log-aktivitas', [ActivityLogController::class, 'destroyOld'])->name('log.destroyOld');
});
