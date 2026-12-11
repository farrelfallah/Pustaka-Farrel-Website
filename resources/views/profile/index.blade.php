
@extends('layouts.app')

@section('title', 'Profil Saya - PustakaFarrel')

@section('content')

<div class="container py-4">

    <!-- JUDUL HALAMAN -->
    <div class="mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-person-circle me-2"
               style="color:#c5a1ed;"></i>
            Profil Saya
        </h2>

        <p style="color:#b9a9ca;">
            Kelola informasi akun PustakaFarrel kamu.
        </p>
    </div>


    <!-- INFORMASI PROFIL -->
    <div class="row g-4">

        <!-- KARTU PROFIL -->
        <div class="col-lg-4">

            <div class="custom-panel text-center h-100">

                <!-- AVATAR -->
                <div class="mx-auto mb-3 d-flex
                            align-items-center justify-content-center"
                     style="
                        width:110px;
                        height:110px;
                        border-radius:50%;
                        background:linear-gradient(135deg,#7952a3,#49365e);
                        color:white;
                        font-size:45px;
                        font-weight:bold;
                        border:4px solid #b99be5;
                     ">

                    {{ strtoupper(substr($user->name, 0, 1)) }}

                </div>

                <h4 class="fw-bold">
                    {{ $user->name }}
                </h4>

                <p style="color:#b9a9ca;">
                    {{ $user->email }}
                </p>

                <span class="badge rounded-pill"
                      style="background:#49365e;color:#e4d1f5;">
                    <i class="bi bi-patch-check me-1"></i>
                    Anggota PustakaFarrel
                </span>

                <hr style="border-color:#49365e;">

                <div class="text-start">

                    <p style="color:#b9a9ca;">
                        <i class="bi bi-calendar-event me-2"></i>
                        Bergabung sejak
                    </p>

                    <h6>
                        {{ $user->created_at?->format('d F Y') ?? '-' }}
                    </h6>

                </div>

            </div>

        </div>


        <!-- FORM EDIT PROFIL -->
        <div class="col-lg-8">

            <div class="custom-panel">

                <div class="mb-4">
                    <h4 class="fw-bold">
                        <i class="bi bi-pencil-square me-2"
                           style="color:#c5a1ed;"></i>
                        Edit Profil
                    </h4>

                    <p style="color:#b9a9ca;">
                        Perbarui informasi akun kamu di sini.
                    </p>
                </div>


                <!-- NOTIFIKASI -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}
                    </div>
                @endif


                <!-- ERROR VALIDASI -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data kamu:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                <form action="{{ route('profile.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')


                    <!-- NAMA -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $user->name) }}"
                               placeholder="Masukkan nama lengkap"
                               required>

                    </div>


                    <!-- EMAIL -->
                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $user->email) }}"
                               placeholder="Masukkan email"
                               required>

                    </div>


                    <hr style="border-color:#49365e;">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-shield-lock me-2"
                           style="color:#c5a1ed;"></i>
                        Ganti Password
                    </h5>

                    <p style="color:#b9a9ca;font-size:13px;">
                        Kosongkan jika tidak ingin mengganti password.
                    </p>


                    <!-- PASSWORD BARU -->
                    <div class="mb-3">

                        <label class="form-label">
                            Password Baru
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Minimal 8 karakter"
                               autocomplete="new-password">

                    </div>


                    <!-- KONFIRMASI PASSWORD -->
                    <div class="mb-4">

                        <label class="form-label">
                            Konfirmasi Password Baru
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password baru"
                               autocomplete="new-password">

                    </div>


                    <!-- TOMBOL SIMPAN -->
                    <div class="d-flex gap-2 flex-wrap">

                        <button type="submit"
                                class="btn btn-purple px-4">

                            <i class="bi bi-save me-2"></i>
                            Simpan Perubahan

                        </button>

                        <a href="{{ route('buku.index') }}"
                           class="btn btn-outline-purple px-4">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
