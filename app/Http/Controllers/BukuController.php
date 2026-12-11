<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // HALAMAN BERANDA
    public function index(Request $request)
    {
        $query = Buku::query();

        // Pencarian berdasarkan judul dan penulis
        if ($request->filled('q')) {
            $keyword = $request->input('q');

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', '%' . $keyword . '%')
                  ->orWhere('penulis', 'like', '%' . $keyword . '%');
            });
        }

        // Mengurutkan buku berdasarkan ID terbaru
        $bukus = $query->orderByDesc('id')->get();

        return view('buku.index', compact('bukus'));
    }

    // HALAMAN DETAIL BUKU
    public function detail($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.detail', compact('buku'));
    }

    // HALAMAN MEMBACA BUKU
    public function baca($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.baca', compact('buku'));
    }
}