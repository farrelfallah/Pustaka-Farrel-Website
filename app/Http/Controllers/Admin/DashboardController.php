<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();

        $totalKategori = Kategori::count();

        $totalPengguna = User::count();

        $totalPeminjaman = Peminjaman::count();

        $bukuTersedia = Buku::where('stok', '>', 0)->count();

        $bukuHabis = Buku::where('stok', 0)->count();

        $peminjamanAktif = Peminjaman::where(
            'status',
            'dipinjam'
        )->count();

        $peminjamanTerbaru = Peminjaman::with([
            'buku',
            'user'
        ])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalKategori',
            'totalPengguna',
            'totalPeminjaman',
            'bukuTersedia',
            'bukuHabis',
            'peminjamanAktif',
            'peminjamanTerbaru'
        ));
    }
}
