<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\Buku;
use App\Models\Peminjaman;

class KoleksiController extends Controller
{
    // =====================================
    // HALAMAN BACA NANTI
    // =====================================

    public function index()
    {
        $bukus = Auth::user()
            ->bukuTersimpan()
            ->get();

        return view('koleksi.index', compact('bukus'));
    }

    // =====================================
    // SIMPAN BACA NANTI
    // =====================================

    public function simpan($id)
    {
        $buku = Buku::findOrFail($id);

        Auth::user()->bukuTersimpan()
            ->syncWithoutDetaching([$buku->id]);

        return back()->with(
            'success',
            'Buku berhasil disimpan ke Baca Nanti.'
        );
    }

    // =====================================
    // HAPUS BACA NANTI
    // =====================================

    public function hapus($id)
    {
        Auth::user()
            ->bukuTersimpan()
            ->detach($id);

        return back()->with(
            'success',
            'Buku berhasil dihapus dari Baca Nanti.'
        );
    }

    // =====================================
    // HALAMAN PEMINJAMAN
    // =====================================

    public function peminjaman()
    {
        $peminjamans = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->orderByDesc('tanggal_pinjam')
            ->get();

        return view(
            'peminjaman.index',
            compact('peminjamans')
        );
    }

    // =====================================
    // PROSES PINJAM BUKU
    // =====================================

    public function pinjam($id)
    {
        try {

            DB::transaction(function () use ($id) {

                // Mengunci data buku
                $buku = DB::table('buku')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$buku) {
                    throw ValidationException::withMessages([
                        'buku' => 'Buku tidak ditemukan.'
                    ]);
                }

                // Memeriksa stok
                if ($buku->stok <= 0) {
                    throw ValidationException::withMessages([
                        'stok' => 'Maaf, stok buku sedang habis.'
                    ]);
                }

                // Memeriksa peminjaman aktif
                $sudahPinjam = DB::table('peminjaman')
                    ->where('user_id', Auth::id())
                    ->where('buku_id', $id)
                    ->where('status', 'dipinjam')
                    ->exists();

                if ($sudahPinjam) {
                    throw ValidationException::withMessages([
                        'peminjaman' => 'Kamu masih meminjam buku ini.'
                    ]);
                }

                // Menyimpan peminjaman
                DB::table('peminjaman')->insert([
                    'user_id' => Auth::id(),
                    'buku_id' => $id,
                    'tanggal_pinjam' => now(),
                    'tanggal_kembali' => null,
                    'status' => 'dipinjam',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Mengurangi stok
                DB::table('buku')
                    ->where('id', $id)
                    ->decrement('stok');

            });

            return redirect()
                ->route('peminjaman.index')
                ->with(
                    'success',
                    'Buku berhasil dipinjam! Stok otomatis berkurang.'
                );

        } catch (ValidationException $e) {

            throw $e;

        } catch (\Throwable $e) {

            Log::error('Gagal meminjam buku: ' . $e->getMessage());

            return back()->with(
                'error',
                'Terjadi kesalahan saat memproses peminjaman.'
            );
        }
    }

    // =====================================
    // PROSES PENGEMBALIAN BUKU
    // =====================================

    public function kembalikan($id)
    {
        try {

            DB::transaction(function () use ($id) {

                // Mencari peminjaman milik pengguna
                $item = DB::table('peminjaman')
                    ->where('id', $id)
                    ->where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->first();

                if (!$item) {
                    throw ValidationException::withMessages([
                        'peminjaman' => 'Data peminjaman tidak ditemukan.'
                    ]);
                }

                if ($item->status !== 'dipinjam') {
                    throw ValidationException::withMessages([
                        'status' => 'Buku sudah dikembalikan.'
                    ]);
                }

                // Mengunci data buku
                $buku = DB::table('buku')
                    ->where('id', $item->buku_id)
                    ->lockForUpdate()
                    ->first();

                if (!$buku) {
                    throw ValidationException::withMessages([
                        'buku' => 'Data buku tidak ditemukan.'
                    ]);
                }

                // Mengubah status peminjaman
                DB::table('peminjaman')
                    ->where('id', $id)
                    ->update([
                        'status' => 'dikembalikan',
                        'tanggal_kembali' => now(),
                        'updated_at' => now(),
                    ]);

                // Menambahkan stok kembali
                DB::table('buku')
                    ->where('id', $item->buku_id)
                    ->increment('stok');

            });

            return redirect()
                ->route('peminjaman.index')
                ->with(
                    'success',
                    'Buku berhasil dikembalikan! Stok bertambah kembali.'
                );

        } catch (ValidationException $e) {

            throw $e;

        } catch (\Throwable $e) {

            Log::error('Gagal mengembalikan buku: ' . $e->getMessage());

            return back()->with(
                'error',
                'Terjadi kesalahan saat memproses pengembalian.'
            );
        }
    }
}