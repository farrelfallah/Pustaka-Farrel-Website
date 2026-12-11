<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // DAFTAR KATEGORI
    public function index()
    {
        $kategori = Kategori::withCount('buku')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    // FORM TAMBAH
    public function create()
    {
        $kategori = new Kategori();

        return view('admin.kategori.create', compact('kategori'));
    }

    // SIMPAN KATEGORI
    public function store(Request $request)
    {
        Kategori::create($this->validasi($request));

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    // UPDATE
    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->validasi($request));

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // HAPUS
    public function destroy(Kategori $kategori)
    {
        if ($kategori->buku()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak bisa dihapus karena masih memiliki buku.'
            );
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    // VALIDASI
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ]);
    }
}