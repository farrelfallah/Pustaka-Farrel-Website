
@extends('layouts.app')

@section('title', 'Peminjaman - PustakaFarrel')

@section('content')

<div class="container py-5">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <span class="badge bg-secondary mb-2">
                PUSTAKAFARREL
            </span>

            <h2 class="section-title mb-2">
                <i class="bi bi-journal-bookmark me-2"></i>
                Buku yang Saya Pinjam
            </h2>

            <p class="text-muted mb-0">
                Kelola buku yang sedang kamu pinjam di sini.
            </p>
        </div>

        <a href="{{ route('buku.index') }}" class="btn btn-purple">
            <i class="bi bi-plus-circle me-2"></i>
            Pinjam Buku Lagi
        </a>

    </div>


    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">

            <div class="summary-card">
                <div class="d-flex align-items-center gap-3">

                    <div class="summary-icon">
                        <i class="bi bi-book-half"></i>
                    </div>

                    <div>
                        <h4>{{ $peminjamans->count() }}</h4>
                        <p>Total Riwayat Peminjaman</p>
                    </div>

                </div>
            </div>

        </div>

        <div class="col-md-6">

            <div class="summary-card">
                <div class="d-flex align-items-center gap-3">

                    <div class="summary-icon">
                        <i class="bi bi-journal-check"></i>
                    </div>

                    <div>
                        <h4>
                            {{ $peminjamans->where('status', 'dipinjam')->count() }}
                        </h4>
                        <p>Buku Sedang Dipinjam</p>
                    </div>

                </div>
            </div>

        </div>

    </div>


    {{-- DAFTAR BUKU --}}
    <div class="row g-4">

        @forelse($peminjamans as $item)

            <div class="col-6 col-md-4 col-lg-3">

                <div class="book-card h-100">

                    {{-- SAMPUL --}}
                    <div class="book-cover">

                        <img
                            src="{{ $item->buku && $item->buku->gambar
                                ? asset('images/buku/' . $item->buku->gambar)
                                : 'https://placehold.co/400x500/21182e/ffffff?text=PustakaFarrel' }}"
                            alt="{{ $item->buku->judul ?? 'Buku' }}"
                            onerror="this.onerror=null;this.src='https://placehold.co/400x500/21182e/ffffff?text=PustakaFarrel';"
                        >

                    </div>


                    {{-- INFORMASI --}}
                    <div class="book-info">

                        <h5>
                            {{ $item->buku->judul ?? 'Buku tidak tersedia' }}
                        </h5>

                        <p>
                            <i class="bi bi-person me-1"></i>
                            {{ $item->buku->penulis ?? '-' }}
                        </p>


                        {{-- STATUS --}}
                        @if($item->status == 'dipinjam')

                            <span class="badge bg-success">
                                <i class="bi bi-bookmark-check me-1"></i>
                                Sedang Dipinjam
                            </span>

                        @else

                            <span class="badge bg-secondary">
                                <i class="bi bi-check-circle me-1"></i>
                                Dikembalikan
                            </span>

                        @endif


                        <hr>


                        {{-- TANGGAL PINJAM --}}
                        <div class="date-info">

                            <small>
                                <i class="bi bi-calendar-event me-1"></i>
                                Tanggal Pinjam
                            </small>

                            <p>
                                {{ $item->tanggal_pinjam
                                    ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d F Y')
                                    : '-' }}
                            </p>

                        </div>


                        {{-- TANGGAL KEMBALI --}}
                        <div class="date-info">

                            <small>
                                <i class="bi bi-calendar-check me-1"></i>
                                Tanggal Kembali
                            </small>

                            <p>
                                {{ $item->tanggal_kembali
                                    ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d F Y')
                                    : 'Belum dikembalikan' }}
                            </p>

                        </div>


                        {{-- TOMBOL PENGEMBALIAN --}}
                        @if($item->status == 'dipinjam')

                            <form
                                action="{{ route('peminjaman.kembalikan', $item->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')"
                            >

                                @csrf

                                <button type="submit"
                                        class="btn btn-purple w-100 mt-2">

                                    <i class="bi bi-arrow-return-left me-1"></i>
                                    Kembalikan Buku

                                </button>

                            </form>

                        @else

                            <button class="btn btn-outline-secondary w-100 mt-2"
                                    disabled>

                                <i class="bi bi-check-circle me-1"></i>
                                Sudah Dikembalikan

                            </button>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            {{-- KOSONG --}}
            <div class="col-12">

                <div class="empty-state text-center">

                    <i class="bi bi-journal-x"></i>

                    <h4 class="mt-3">
                        Belum Ada Buku Dipinjam
                    </h4>

                    <p>
                        Kamu belum memiliki riwayat peminjaman buku.
                        Yuk, cari buku favoritmu!
                    </p>

                    <a href="{{ route('buku.index') }}"
                       class="btn btn-purple mt-2">

                        <i class="bi bi-search me-2"></i>
                        Cari Buku

                    </a>

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection


{{-- CSS HALAMAN PEMINJAMAN --}}
<style>

body {
    background: #17111f;
    color: #eadcf8;
}

.section-title {
    color: #eadcf8;
    font-weight: 700;
}

.summary-card {
    background: #21182e;
    border: 1px solid #49365e;
    border-radius: 15px;
    padding: 20px;
}

.summary-icon {
    width: 55px;
    height: 55px;
    border-radius: 12px;
    background: #7952a3;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
}

.summary-card h4 {
    color: #eadcf8;
    font-weight: bold;
    margin: 0;
}

.summary-card p {
    color: #b9a9ca;
    margin: 0;
    font-size: 13px;
}

.book-card {
    background: #21182e;
    border: 1px solid #49365e;
    border-radius: 15px;
    overflow: hidden;
    transition: .3s;
    color: white;
}

.book-card:hover {
    transform: translateY(-6px);
    border-color: #a77bd4;
    box-shadow: 0 10px 25px rgba(0,0,0,.3);
}

.book-cover {
    width: 100%;
    height: 250px;
    background: #30213f;
    overflow: hidden;
}

.book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.book-info {
    padding: 16px;
}

.book-info h5 {
    font-size: 16px;
    font-weight: bold;
    color: #eadcf8;
    min-height: 40px;
}

.book-info p {
    color: #b9a9ca;
    font-size: 13px;
}

.date-info {
    margin-top: 12px;
}

.date-info small {
    color: #b99be5;
}

.date-info p {
    color: #eadcf8;
    margin-bottom: 0;
}

.btn-purple {
    background: #7952a3;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 15px;
    font-weight: 600;
}

.btn-purple:hover {
    background: #9469bd;
    color: white;
}

.empty-state {
    background: #21182e;
    border: 1px solid #49365e;
    border-radius: 18px;
    padding: 55px 20px;
}

.empty-state i {
    font-size: 60px;
    color: #b99be5;
}

.empty-state h4 {
    color: #eadcf8;
}

.empty-state p {
    color: #b9a9ca;
}

@media(max-width:576px) {

    .book-cover {
        height: 180px;
    }

    .book-info {
        padding: 10px;
    }

    .book-info h5 {
        font-size: 13px;
    }

    .book-info p {
        font-size: 11px;
    }

    .summary-card {
        padding: 14px;
    }

}

</style>
