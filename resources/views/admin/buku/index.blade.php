
@extends('layouts.admin')

@section('title', 'Manajemen Buku')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Manajemen Buku</h3>

        <a href="{{ route('admin.buku.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Buku
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDASI ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            {{-- PENCARIAN --}}
            <form method="GET"
                  action="{{ route('admin.buku.index') }}"
                  class="mb-3">

                <div class="input-group">

                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="Cari judul atau penulis...">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                </div>
            </form>

            {{-- TABEL BUKU --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                            <th>Sampul</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($bukus as $index => $buku)

                            <tr>

                                <td>
                                    {{ $bukus->firstItem() + $index }}
                                </td>

                                {{-- COVER BUKU --}}
                               <td>
                                        @if($buku->cover)
                                            <img src="{{ asset('storage/' . $buku->cover) }}"
                                                alt="{{ $buku->judul }}"
                                                width="65"
                                                height="85"
                                                class="rounded shadow-sm"
                                                style="object-fit: cover;">
                                        @else
                                            <span class="badge bg-secondary">
                                                Belum ada sampul
                                            </span>
                                        @endif
                                    </td>

                                <td>
                                    <strong>{{ $buku->judul }}</strong>
                                </td>

                                <td>
                                    {{ $buku->penulis }}
                                </td>

                                <td>
                                    {{ $buku->kategori->nama_kategori ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $buku->stok > 0 ? 'success' : 'danger' }}">
                                        {{ $buku->stok }}
                                    </span>
                                </td>

                                {{-- TOMBOL AKSI --}}
                                <td>

                                    <a href="{{ route('admin.buku.edit', $buku->id) }}"
                                       class="btn btn-warning btn-sm"
                                       title="Edit Buku">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.buku.destroy', $buku->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                title="Hapus Buku">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-book fs-2 text-secondary"></i>
                                    <p class="mb-0 mt-2">
                                        Belum ada data buku.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            {{ $bukus->links() }}

        </div>
    </div>

</div>

@endsection
