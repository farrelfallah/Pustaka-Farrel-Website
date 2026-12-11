
@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')

<div class="container py-4">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Buku Baru</h5>
        </div>

        <div class="card-body">

            {{-- PESAN VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.buku.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- JUDUL --}}
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           required>
                </div>

                {{-- PENULIS --}}
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text"
                           name="penulis"
                           class="form-control"
                           value="{{ old('penulis') }}"
                           required>
                </div>

                {{-- PENERBIT --}}
                <div class="mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text"
                           name="penerbit"
                           class="form-control"
                           value="{{ old('penerbit') }}">
                </div>

                {{-- TAHUN TERBIT --}}
                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number"
                           name="tahun_terbit"
                           class="form-control"
                           value="{{ old('tahun_terbit') }}">
                </div>

                {{-- KATEGORI --}}
                <div class="mb-3">
                    <label class="form-label">Kategori ID</label>
                    <input type="number"
                           name="kategori_id"
                           class="form-control"
                           value="{{ old('kategori_id') }}">
                </div>

                {{-- STOK --}}
                <div class="mb-3">
                    <label class="form-label">Stok Buku</label>
                    <input type="number"
                           name="stok"
                           class="form-control"
                           value="{{ old('stok', 0) }}"
                           min="0"
                           required>
                </div>

                {{-- UPLOAD COVER --}}
                <div class="mb-3">
                    <label class="form-label">Sampul Buku</label>

                    <input type="file"
                           name="cover"
                           class="form-control @error('cover') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp"
                           required>

                    @error('cover')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Format JPG, JPEG, PNG atau WEBP.
                        Maksimal 2 MB.
                    </small>
                </div>

                {{-- GENRE --}}
                <div class="mb-3">
                    <label class="form-label">Genre</label>
                    <input type="text"
                           name="genre"
                           class="form-control"
                           value="{{ old('genre') }}">
                </div>

                {{-- ISI BUKU --}}
                <div class="mb-3">
                    <label class="form-label">Isi Buku</label>
                    <textarea name="isi_buku"
                              class="form-control"
                              rows="5">{{ old('isi_buku') }}</textarea>
                </div>

                {{-- TOMBOL --}}
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    Simpan Buku
                </button>

                <a href="{{ route('admin.buku.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
