
@extends('layouts.app')

@section('title', 'Beranda - PustakaFarrel')

@section('content')

<div class="container py-4">

    <!-- HERO -->
    <section class="hero mb-4">
        <div class="row align-items-center">

            <div class="col-lg-8">

                <span class="badge bg-secondary mb-3">
                    PERPUSTAKAAN DIGITAL
                </span>

                <h1>
                    Selamat Datang di
                    <span style="color:#c5a1ed;">PustakaFarrel</span>
                </h1>

                <p class="mt-3">
                    Temukan berbagai buku menarik, perluas wawasan,
                    dan nikmati pengalaman membaca secara digital
                    kapan saja dan di mana saja.
                </p>

                <a href="#koleksi" class="btn btn-purple btn-lg mt-2">
                    <i class="bi bi-book me-2"></i>
                    Jelajahi Buku
                </a>

            </div>

            <div class="col-lg-4 text-center mt-4 mt-lg-0">
                <i class="bi bi-bookshelf"
                   style="font-size:120px;color:#c5a1ed;"></i>
            </div>

        </div>
    </section>

    <!-- PENCARIAN -->
    <div class="search-panel mb-4">

        <form action="{{ route('buku.index') }}" method="GET">

            <div class="input-group input-group-lg">

                <span class="input-group-text bg-dark text-white border-secondary">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       name="q"
                       class="form-control"
                       placeholder="Cari judul atau penulis buku..."
                       value="{{ request('q') }}">

                <button class="btn btn-purple" type="submit">
                    Cari Buku
                </button>

            </div>

        </form>

    </div>

    <!-- KOLEKSI BUKU -->
    <section id="koleksi">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="section-title mb-1">Koleksi Buku</h2>

                <p style="color:#b9a9ca;">
                    Jelajahi koleksi buku PustakaFarrel.
                </p>
            </div>

            <span class="badge bg-secondary">
                {{ $bukus->count() }} Buku
            </span>

        </div>

        <div class="row g-4 mt-2">

            @forelse($bukus as $buku)

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="book-card h-100">

                        <!-- SAMPUL BUKU -->
                        <div class="book-cover">

                            @if($buku->cover)

                                <img
                                    src="{{ asset('storage/' . $buku->cover) }}"
                                    class="card-img-top"
                                    alt="Sampul {{ $buku->judul }}"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='https://placehold.co/400x500/21182e/ffffff?text=Cover+Tidak+Tersedia';"
                                >

                            @else

                                <div class="text-center text-white d-flex flex-column justify-content-center align-items-center h-100">

                                    <i class="bi bi-book fs-1"></i>

                                    <p class="mb-0">
                                        Belum ada sampul
                                    </p>

                                </div>

                            @endif

                        </div>

                        <!-- INFORMASI BUKU -->
                        <div class="book-info">

                            <h5>{{ $buku->judul }}</h5>

                            <p>
                                <i class="bi bi-person me-1"></i>
                                {{ $buku->penulis }}
                            </p>

                            <p>
                                <i class="bi bi-box-seam me-1"></i>
                                Stok: {{ $buku->stok }}
                            </p>

                            <a href="{{ route('buku.detail', $buku->id) }}"
                               class="btn btn-purple w-100">

                                <i class="bi bi-book me-1"></i>
                                Lihat Detail

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="empty-state text-center">

                        <i class="bi bi-book"
                           style="font-size:55px;color:#b99be5;"></i>

                        <h4 class="mt-3">Buku Tidak Ditemukan</h4>

                        <p style="color:#b9a9ca;">
                            Silakan coba kata kunci pencarian lainnya.
                        </p>

                        <a href="{{ route('buku.index') }}"
                           class="btn btn-purple">
                            Tampilkan Semua Buku
                        </a>

                    </div>

                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection

@push('styles')

<style>

/* HERO */
.hero {
    background: linear-gradient(120deg, #24182f, #50345f);
    padding: 45px;
    border-radius: 22px;
    border: 1px solid #49365e;
}

.hero h1 {
    font-size: clamp(25px, 4vw, 42px);
    font-weight: 800;
}

.hero p {
    color: #d7c6e7;
    font-size: 17px;
    line-height: 1.8;
}

/* PENCARIAN */
.search-panel {
    background: #251a30;
    padding: 20px;
    border: 1px solid #49365e;
    border-radius: 15px;
}

.search-panel input {
    background: #352341;
    color: white;
    border-color: #76558f;
}

.search-panel input:focus {
    background: #352341;
    color: white;
    border-color: #bd91e9;
    box-shadow: 0 0 0 .2rem rgba(189,145,233,.2);
}

.search-panel input::placeholder {
    color: #c1b0d0;
}

/* TOMBOL UNGU */
.btn-purple {
    background: #7952a3;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 18px;
    font-weight: 600;
}

.btn-purple:hover {
    background: #9469bd;
    color: white;
}

/* JUDUL KOLEKSI */
.section-title {
    color: #eadcf8;
    font-weight: 700;
}

/* CARD BUKU */
.book-card {
    background: #21182e;
    border: 1px solid #49365e;
    border-radius: 15px;
    overflow: hidden;
    transition: .3s;
    color: white;
}

.book-card:hover {
    transform: translateY(-7px);
    border-color: #a77bd4;
    box-shadow: 0 10px 25px rgba(0,0,0,.35);
}

/* SAMPUL BUKU */
.book-cover {
    width: 100%;
    height: 260px;
    overflow: hidden;
    background: #30213f;
}

.book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* INFORMASI BUKU */
.book-info {
    padding: 15px;
}

.book-info h5 {
    font-size: 16px;
    font-weight: 700;
    color: #eadcf8;
    min-height: 40px;
}

.book-info p {
    font-size: 13px;
    color: #b9a9ca;
}

/* EMPTY STATE */
.empty-state {
    background: #21182e;
    border: 1px solid #49365e;
    border-radius: 15px;
    padding: 50px 20px;
}

/* RESPONSIVE */
@media(max-width:576px) {

    .hero {
        padding: 25px;
    }

    .book-cover {
        height: 190px;
    }

    .book-info {
        padding: 10px;
    }

    .book-info h5 {
        font-size: 13px;
    }

    .search-panel {
        padding: 12px;
    }

}

</style>

@endpush
