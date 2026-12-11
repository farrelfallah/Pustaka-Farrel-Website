@extends('layouts.app')

@section('title', $buku->judul . ' - PustakaFarrel')

@section('content')

\<div class="container py-5">

```
{{-- NAVIGASI --}}
<a href="{{ route('buku.index') }}" class="btn btn-outline-light mb-4">
    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
</a>

<div class="detail-card p-4">

    <div class="row g-4">

        {{-- SAMPUL --}}
        <div class="col-md-4 text-center">

            <img
                src="{{ $buku->gambar
                    ? asset('images/buku/'.$buku->gambar)
                    : 'https://placehold.co/400x550/21182e/ffffff?text=PustakaFarrel' }}"
                class="img-fluid rounded shadow"
                style="max-height:450px;"
                alt="{{ $buku->judul }}"
            >

        </div>

        {{-- INFORMASI --}}
        <div class="col-md-8">

            <h1 class="text-white fw-bold">
                {{ $buku->judul }}
            </h1>

            <h5 class="text-purple mb-4">
                {{ $buku->penulis }}
            </h5>

            <hr>

            <p><strong>Penerbit:</strong> {{ $buku->penerbit ?? '-' }}</p>

            <p><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit ?? '-' }}</p>

            <p><strong>Genre:</strong> {{ $buku->genre ?? '-' }}</p>

            <p>
                <strong>Stok:</strong>

                @if($buku->stok > 0)
                    <span class="badge bg-success">
                        {{ $buku->stok }} tersedia
                    </span>
                @else
                    <span class="badge bg-danger">
                        Stok habis
                    </span>
                @endif
            </p>

            <div class="d-flex flex-wrap gap-2 mt-4">

                {{-- BACA BUKU --}}
                <a href="{{ route('buku.baca', $buku->id) }}"
                   class="btn btn-purple">
                    <i class="bi bi-book"></i>
                    Baca Buku
                </a>

                {{-- BACA NANTI --}}
                <form action="{{ route('koleksi.simpan', $buku->id) }}"
                      method="POST">
                    @csrf

                    <button class="btn btn-outline-light">
                        <i class="bi bi-bookmark"></i>
                        Baca Nanti
                    </button>
                </form>

                {{-- PINJAM --}}
                @if($buku->stok > 0)

                    <form action="{{ route('peminjaman.pinjam', $buku->id) }}"
                          method="POST">
                        @csrf

                        <button class="btn btn-success">
                            <i class="bi bi-journal-check"></i>
                            Pinjam Buku
                        </button>
                    </form>

                @else

                    <button class="btn btn-secondary" disabled>
                        Stok Habis
                    </button>

                @endif

            </div>

        </div>

    </div>

    <hr class="my-5">

    {{-- SINOPSIS --}}
    <h3 class="text-white mb-3">
        <i class="bi bi-book-half"></i>
        Sinopsis Buku
    </h3>

    <div class="text-light detail-text">
        {{ $buku->deskripsi ?? 'Sinopsis belum tersedia.' }}
    </div>

    <hr class="my-5">

    {{-- INFORMASI ISI --}}
    <h3 class="text-white mb-3">
        <i class="bi bi-journal-text"></i>
        Isi dan Ringkasan Cerita
    </h3>

    <div class="text-light detail-text">
        {!! nl2br(e($buku->isi ?? 'Ringkasan cerita belum tersedia.')) !!}
    </div>

</div>
```

\</div>

\<style> .detail-card {     background: #21182e;     border: 1px solid #49365e;     border-radius: 18px;     color: white; }  .text-purple {     color: #c5a1ed; }  .detail-text {     line-height: 1.9;     font-size: 16px; }  .btn-purple {     background: #7952a3;     color: white;     border: none; }  .btn-purple\:hover {     background: #9469bd;     color: white; } \</style>

@endsection
