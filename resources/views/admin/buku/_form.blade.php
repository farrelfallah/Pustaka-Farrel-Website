
<div class="mb-3">
    <label class="form-label">Kategori Buku</label>

    <select name="kategori_id"
            class="form-select @error('kategori_id') is-invalid @enderror">

        <option value="">Pilih Kategori</option>

        @foreach($kategori as $item)
            <option value="{{ $item->id }}"
                {{ old('kategori_id', $buku->kategori_id) == $item->id ? 'selected' : '' }}>
                {{ $item->nama_kategori }}
            </option>
        @endforeach

    </select>

    @error('kategori_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Judul Buku</label>

    <input type="text"
           name="judul"
           value="{{ old('judul', $buku->judul) }}"
           class="form-control @error('judul') is-invalid @enderror">

    @error('judul')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Penulis</label>

    <input type="text"
           name="penulis"
           value="{{ old('penulis', $buku->penulis) }}"
           class="form-control">

    @error('penulis')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Penerbit</label>

    <input type="text"
           name="penerbit"
           value="{{ old('penerbit', $buku->penerbit) }}"
           class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Tahun Terbit</label>

    <input type="number"
           name="tahun_terbit"
           value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
           class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Stok Buku</label>

    <input type="number"
           name="stok"
           min="0"
           value="{{ old('stok', $buku->stok ?? 0) }}"
           class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Nama File Gambar</label>

    <input type="text"
           name="gambar"
           value="{{ old('gambar', $buku->gambar) }}"
           class="form-control"
           placeholder="Contoh: buku1.jpg">
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi Buku</label>

    <textarea name="deskripsi"
              rows="4"
              class="form-control">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
</div>
