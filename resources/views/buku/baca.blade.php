@extends('layouts.app')

@section('title', 'Baca ' . $buku->judul)

@section('content')

\<div class="container py-5">

```
<a href="{{ route('buku.detail', $buku->id) }}"
   class="btn btn-outline-light mb-4">
    <i class="bi bi-arrow-left"></i> Kembali ke Detail Buku
</a>

<div class="reading-card p-4 p-md-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold">{{ $buku->judul }}</h1>

        <h5 class="text-purple mt-3">
            Penulis: {{ $buku->penulis }}
        </h5>

        <hr>

    </div>

    <h2 class="mb-4">Sinopsis</h2>

    <p class="reading-text">
        {{ $buku->deskripsi ?? 'Sinopsis belum tersedia.' }}
    </p>

    <hr class="my-5">

    <h2 class="mb-4">Isi Buku</h2>

    <div class="reading-text">
        {!! nl2br(e($buku->isi ?? 'Konten bacaan belum tersedia.')) !!}
    </div>

</div>
```

\</div>

\<style> .reading-card {     background: #21182e;     color: white;     border-radius: 18px; }  .reading-text {     font-size: 17px;     line-height: 2;     color: #e5d8ef;     text-align: justify; }  .text-purple {     color: #c5a1ed; } \</style>

@endsection
