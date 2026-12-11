<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBukuController extends Controller
{
    // HALAMAN DAFTAR BUKU
    public function index()
    {
        $bukus = Buku::with('kategori')
            ->latest()
            ->paginate(10);

        return view('admin.buku.index', compact('bukus'));
    }

    // HALAMAN TAMBAH BUKU
    public function create()
    {
        $kategoris = Kategori::all();

        return view('admin.buku.create', compact('kategoris'));
    }

    // PROSES SIMPAN BUKU + UPLOAD COVER
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'kategori_id' => 'nullable|integer|exists:kategori,id',
            'stok' => 'required|integer|min:0',
            'genre' => 'nullable|string|max:255',
            'isi_buku' => 'nullable|string',

            'cover' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // SIMPAN COVER KE STORAGE
        $validated['cover'] = $request->file('cover')
            ->store('cover-buku', 'public');

        Buku::create($validated);

        return redirect()
            ->route('admin.buku.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    // HALAMAN EDIT BUKU
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategoris = Kategori::all();

        return view('admin.buku.edit', compact('buku', 'kategoris'));
    }

    // PROSES UPDATE BUKU
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'kategori_id' => 'nullable|integer|exists:kategori,id',
            'stok' => 'required|integer|min:0',
            'genre' => 'nullable|string|max:255',
            'isi_buku' => 'nullable|string',

            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // JIKA ADA COVER BARU
        if ($request->hasFile('cover')) {

            // HAPUS COVER LAMA
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }

            // SIMPAN COVER BARU
            $validated['cover'] = $request->file('cover')
                ->store('cover-buku', 'public');
        }

        $buku->update($validated);

        return redirect()
            ->route('admin.buku.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    // PROSES HAPUS BUKU
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // HAPUS FILE COVER
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect()
            ->route('admin.buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}