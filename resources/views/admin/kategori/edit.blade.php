
@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

<div class="container py-4">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">
            <h4>Edit Kategori</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.kategori.update', $kategori->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                @include('admin.kategori._form')

                <button class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.kategori.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
