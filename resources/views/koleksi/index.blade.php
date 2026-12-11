
@extends('layouts.app')

@section('title', 'Baca Nanti - PustakaFarrel')

@section('content')

<div class="container py-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div>
            <h2 class="text-white fw-bold">
                <i class="bi bi-bookmark-heart me-2"></i>
                Baca Nanti
            </h2>

            <p style="color:#b9a9ca;">
                Kumpulan buku yang kamu simpan untuk dibaca nanti.
            </p>
        </div>

        <span class="badge bg-secondary p-2">
            {{ $bukus->count() }} Buku Tersimpan
        </span>

    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <!-- PENCARIAN -->
    <div class="search-panel mb-4">

        <form action="{{ route('koleksi.index') }}" method="GET">

            <div class="input-group">

                <span class="input-group-text search-icon">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       name="q"
                       class="form-control search-input"
                       placeholder="Cari buku tersimpan..."
                       value="{{ request('q') }}">

                <button type="submit" class="btn btn-purple">
                    Cari
                </button>

            </div>

        </form>

    </div>

    <!-- DAFTAR BUKU -->
    <div class="row g-4">

        @forelse($bukus as $buku)

            <div class="col-6 col-md-4 col-lg-3">

                <div class="saved-book-card h-100">

                    <!-- SAMPUL -->
                    <div class="saved-book-cover">

                        <img
                            src="{{ $buku->gambar
                                ? asset('images/buku/' . $buku->gambar)
                                : 'https://placehold.co/400x500/21182e/ffffff?text=PustakaFarrel' }}"
                            alt="{{ $buku->judul }}"
                            onerror="this.onerror=null;this.src='https://placehold.co/400x500/21182e/ffffff?text=PustakaFarrel';"
                        >

                        <span class="saved-label">
                            <i class="bi bi-bookmark-heart-fill"></i>
                            Tersimpan
                        </span>

                    </div>

                    <!-- INFORMASI -->
                    <div class="saved-book-info">

                        <h5>{{ $buku->judul }}</h5>

                        <p>
                            <i class="bi bi-person me-1"></i>
                            {{ $buku->penulis }}
                        </p>

                        <a href="{{ route('buku.detail', $buku->id) }}"
                           class="btn btn-purple w-100 mb-2">

                            <i class="bi bi-book me-1"></i>
                            Lihat Detail

                        </a>

                        <form action="{{ route('koleksi.hapus', $buku->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus buku ini dari Baca Nanti?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger w-100">

                                <i class="bi bi-trash me-1"></i>
                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <!-- KOSONG -->
            <div class="col-12">

                <div class="empty-collection text-center">

                    <div class="empty-icon">
                        <i class="bi bi-bookmark-heart"></i>
                    </div>

                    <h4 class="text-white fw-bold mt-3">
                        Belum Ada Buku Tersimpan
                    </h4>

                    <p style="color:#b9a9ca;">
                        Kamu belum menyimpan buku apa pun.
                        Yuk, jelajahi koleksi buku PustakaFarrel!
                    </p>

                    <a href="{{ route('buku.index') }}"
                       class="btn btn-purple mt-2">

                        <i class="bi bi-search me-2"></i>
                        Jelajahi Buku

                    </a>

                </div>

            </div>

        @endforelse

    </div>

</div>

<style>

/* PANEL PENCARIAN */
.search-panel {
    background: #21182e;
    padding: 18px;
    border-radius: 14px;
    border: 1px solid #49365e;
}

.search-icon {
    background: #30213f;
    color: white;
    border-color: #59436f;
}

.search-input {
    background: #30213f;
    color: white;
    border-color: #59436f;
}

.search-input:focus {
    background: #30213f;
    color: white;
    border-color: #c5a1ed;
    box-shadow: none;
}

.search-input::placeholder {
    color: #b9a9ca;
}

/* KARTU BUKU */
.saved-book-card {
    background: #21182e;
    border: 1px solid #49365e;
    border-radius: 15px;
    overflow: hidden;
    transition: .3s ease;
}

.saved-book-card:hover {
    transform: translateY(-6px);
    border-color: #b99be5;
    box-shadow: 0 10px 25px rgba(0,0,0,.3);
}

/* SAMPUL */
.saved-book-cover {
    height: 260px;
    position: relative;
    background: #30213f;
    overflow: hidden;
}

.saved-book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .4s ease;
}

.saved-book-card:hover .saved-book-cover img {
    transform: scale(1.05);
}

/* LABEL */
.saved-label {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #7952a3;
    color: white;
    padding: 6px 10px;
    border-radius: 7px;
    font-size: 11px;
}

/* INFORMASI */
.saved-book-info {
    padding: 15px;
}

.saved-book-info h5 {
    color: #eadcf8;
    font-size: 16px;
    font-weight: bold;
    min-height: 40px;
}

.saved-book-info p {
    color: #b9a9ca;
    font-size: 13px;
    min-height: 20px;
}

/* TOMBOL */
.btn-purple {
    background: #7952a3;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    padding: 9px;
}

.btn-purple:hover {
    background: #9469bd;
    color: white;
}

/* KOSONG */
.empty-collection {
    background: #21182e;
    border: 1px dashed #7952a3;
    border-radius: 16px;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 65px;
    color: #b99be5;
}

/* RESPONSIVE */
@media(max-width:576px) {

    .saved-book-cover {
        height: 190px;
    }

    .saved-book-info {
        padding: 10px;
    }

    .saved-book-info h5 {
        font-size: 13px;
    }

    .saved-book-info .btn {
        font-size: 12px;
    }

}

</style>

@endsection
