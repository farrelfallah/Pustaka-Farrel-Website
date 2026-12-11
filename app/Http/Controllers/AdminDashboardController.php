<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Mengambil jumlah data dari database
        $totalBuku = Schema::hasTable('buku')
            ? DB::table('buku')->count()
            : 0;

        $totalKategori = Schema::hasTable('kategori')
            ? DB::table('kategori')->count()
            : 0;

        $totalPeminjaman = Schema::hasTable('peminjaman')
            ? DB::table('peminjaman')->count()
            : 0;

        $totalPengguna = Schema::hasTable('users')
            ? DB::table('users')->count()
            : 0;

        $totalBacaNanti = Schema::hasTable('baca_nanti')
            ? DB::table('baca_nanti')->count()
            : 0;

        // Mengambil 5 buku terbaru
        $bukuTerbaru = Schema::hasTable('buku')
            ? DB::table('buku')
                ->select('id', 'judul', 'penulis', 'stok')
                ->orderByDesc('id')
                ->limit(5)
                ->get()
            : collect();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalKategori',
            'totalPeminjaman',
            'totalPengguna',
            'totalBacaNanti',
            'bukuTerbaru'
        ));
    }
}
