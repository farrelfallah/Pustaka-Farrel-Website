
@extends('layouts.admin')

@section('title', 'Manajemen Peminjaman')

@section('content')

<div class="container-fluid py-4">

    <h3 class="fw-bold mb-2">
        Manajemen Peminjaman
    </h3>

    <p class="text-secondary">
        Kelola seluruh transaksi peminjaman buku pengguna.
    </p>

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

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($peminjamans as $index => $item)

                            <tr>

                                <td>
                                    {{ $peminjamans->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $item->user->name ?? 'Pengguna tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ $item->buku->judul ?? 'Buku tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ $item->tanggal_pinjam
                                        ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $item->tanggal_kembali
                                        ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>

                                    @if($item->status == 'dipinjam')

                                        <span class="badge bg-warning text-dark">
                                            Dipinjam
                                        </span>

                                    @else

                                        <span class="badge bg-success">
                                            Dikembalikan
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if($item->status == 'dipinjam')

                                        <form
                                            action="{{ route('admin.peminjaman.kembalikan', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Proses pengembalian buku ini?')">

                                            @csrf

                                            <button class="btn btn-success btn-sm">

                                                <i class="bi bi-check-circle me-1"></i>
                                                Kembalikan

                                            </button>

                                        </form>

                                    @else

                                        <span class="text-secondary small">
                                            Selesai
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center py-4">

                                    <i class="bi bi-journal-x fs-1 text-secondary"></i>

                                    <p class="mt-2 mb-0">
                                        Belum ada transaksi peminjaman.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $peminjamans->links() }}

        </div>

    </div>

</div>

@endsection
