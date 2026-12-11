
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;


// ==========================================
// HALAMAN AWAL WEBSITE
// ==========================================

Route::get('/', function () {

    if (auth()->check()) {
        return redirect()->route('buku.index');
    }

    return redirect()->route('login');

});


// ==========================================
// REGISTRASI DAN LOGIN
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'loginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

    Route::get('/register', [AuthController::class, 'registerForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.proses');

});


// ==========================================
// HALAMAN SETELAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // ======================================
    // PROFIL PENGGUNA
    // ======================================

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');


    // ======================================
    // BERANDA
    // ======================================

    Route::get('/beranda', [BukuController::class, 'index'])
        ->name('buku.index');


    // ======================================
    // DETAIL DAN MEMBACA BUKU
    // ======================================

    Route::get('/buku/{id}', [BukuController::class, 'detail'])
        ->name('buku.detail');

    Route::get('/baca/{id}', [BukuController::class, 'baca'])
        ->name('buku.baca');


    // ======================================
    // BACA NANTI
    // ======================================

    Route::get('/baca-nanti', [KoleksiController::class, 'index'])
        ->name('koleksi.index');

    Route::post('/baca-nanti/{id}', [KoleksiController::class, 'simpan'])
        ->name('koleksi.simpan');

    Route::delete('/baca-nanti/{id}', [KoleksiController::class, 'hapus'])
        ->name('koleksi.hapus');


    // ======================================
    // PEMINJAMAN BUKU
    // ======================================

    Route::get('/peminjaman', [KoleksiController::class, 'peminjaman'])
        ->name('peminjaman.index');

    Route::post('/pinjam/{id}', [KoleksiController::class, 'pinjam'])
        ->name('peminjaman.pinjam');

    Route::post('/kembalikan/{id}', [KoleksiController::class, 'kembalikan'])
        ->name('peminjaman.kembalikan');


    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});


// ==========================================
// DASHBOARD ADMIN PUSTAKAFARREL
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');

    });
