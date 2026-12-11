
@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between mb-4">

        <h3>Manajemen Kategori</h3>

        <a href="{{ route('admin.kategori.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Kategori
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Buku</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kategori as $index => $item)

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>{{ $item->nama_kategori }}</td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $item->buku_count }} Buku
                                    </span>
                                </td>

                                <td>

                                    <a href="{{ route('admin.kategori.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.kategori.destroy', $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin menghapus kategori ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada kategori.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
