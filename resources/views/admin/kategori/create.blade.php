
@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')

<div class="container py-4">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">
            <h4>Tambah Kategori</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.kategori.store') }}"
                  method="POST">

                @csrf

                @include('admin.kategori._form')

                <button class="btn btn-primary">
                    Simpan Kategori
                </button>

                <a href="{{ route('admin.kategori.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
