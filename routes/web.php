
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BukuController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminBukuController;


// ==========================================
// HALAMAN AWAL
// ==========================================

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('buku.index');
    }

    return redirect()->route('login');
});


// ==========================================
// DASHBOARD ADMIN
// ==========================================

// Untuk pengembangan lokal.
// Belum menggunakan akun atau login admin.

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard');


// ==========================================
// MODUL ADMIN BUKU
// ==========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // DAFTAR BUKU
    Route::get('/buku', [AdminBukuController::class, 'index'])
        ->name('buku.index');

    // TAMBAH BUKU
    Route::get('/buku/create', [AdminBukuController::class, 'create'])
        ->name('buku.create');

    // SIMPAN BUKU
    Route::post('/buku', [AdminBukuController::class, 'store'])
        ->name('buku.store');

    // EDIT BUKU
    Route::get('/buku/{id}/edit', [AdminBukuController::class, 'edit'])
        ->name('buku.edit');

    // UPDATE BUKU
    Route::put('/buku/{id}', [AdminBukuController::class, 'update'])
        ->name('buku.update');

    // HAPUS BUKU
    Route::delete('/buku/{id}', [AdminBukuController::class, 'destroy'])
        ->name('buku.destroy');

});


// ==========================================
// SEMUA HALAMAN PENGGUNA SETELAH LOGIN
// ==========================================

Route::middleware(['auth'])->group(function () {

    // BERANDA
    Route::get('/beranda', [BukuController::class, 'index'])
        ->name('buku.index');

    // DETAIL BUKU
    Route::get('/buku/{id}', [BukuController::class, 'detail'])
        ->name('buku.detail');

    // MEMBACA BUKU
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
    // PEMINJAMAN
    // ======================================

    Route::get('/peminjaman', [KoleksiController::class, 'peminjaman'])
        ->name('peminjaman.index');

    Route::post('/pinjam/{id}', [KoleksiController::class, 'pinjam'])
        ->name('peminjaman.pinjam');

    Route::post('/kembalikan/{id}', [KoleksiController::class, 'kembalikan'])
        ->name('peminjaman.kembalikan');


    // ======================================
    // PROFIL PENGGUNA
    // ======================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// ==========================================
// AUTENTIKASI LARAVEL BREEZE
// ==========================================

require __DIR__.'/auth.php';
