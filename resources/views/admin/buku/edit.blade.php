
@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content')

<div class="container py-4">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">
            <h4 class="mb-0">Edit Buku</h4>
        </div>

        <div class="card-body">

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

            <form action="{{ route('admin.buku.update', $buku->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- FORM DATA BUKU --}}
                @include('admin.buku._form')

                {{-- SAMPUL BUKU SAAT INI --}}
                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Sampul Buku Saat Ini
                    </label>

                    @if($buku->cover)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $buku->cover) }}"
                                 alt="{{ $buku->judul }}"
                                 width="120"
                                 height="160"
                                 class="rounded shadow-sm"
                                 style="object-fit: cover;">
                        </div>
                    @else
                        <div class="mb-3">
                            <span class="badge bg-secondary">
                                Belum ada sampul buku
                            </span>
                        </div>
                    @endif

                    {{-- GANTI SAMPUL --}}
                    <label class="form-label">
                        Ganti Sampul Buku
                    </label>

                    <input type="file"
                           name="cover"
                           class="form-control @error('cover') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">

                    @error('cover')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Format JPG, JPEG, PNG atau WEBP.
                        Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti sampul.
                    </small>

                </div>

                {{-- TOMBOL --}}
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.buku.index') }}"
                   class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
