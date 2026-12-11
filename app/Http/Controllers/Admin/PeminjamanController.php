<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // MENAMPILKAN SELURUH PEMINJAMAN
    public function index()
    {
        $peminjamans = Peminjaman::with([
            'buku',
            'user'
        ])->latest()->paginate(10);

        return view(
            'admin.peminjaman.index',
            compact('peminjamans')
        );
    }

    // PROSES PENGEMBALIAN OLEH ADMIN
    public function kembalikan($id)
    {
        try {

            DB::transaction(function () use ($id) {

                $item = Peminjaman::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($item->status !== 'dipinjam') {
                    throw new \RuntimeException(
                        'Transaksi ini sudah dikembalikan.'
                    );
                }

                $buku = Buku::whereKey($item->buku_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $item->update([
                    'status' => 'dikembalikan',
                    'tanggal_kembali' => now(),
                ]);

                $buku->increment('stok');
            });

            return back()->with(
                'success',
                'Pengembalian buku berhasil diproses.'
            );

        } catch (\RuntimeException $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
}