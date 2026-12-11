
@extends('layouts.app')

@section('title', 'Profil - PustakaFarrel')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2 class="text-white fw-bold">
            <i class="bi bi-person-circle me-2"></i>
            Profil Saya
        </h2>

        <p style="color:#b9a9ca;">
            Kelola informasi akun PustakaFarrel kamu.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <!-- INFORMASI PENGGUNA -->
        <div class="col-lg-4">

            <div class="profile-card text-center">

                <div class="profile-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <h4 class="mt-3 text-white fw-bold">
                    {{ $user->name }}
                </h4>

                <p style="color:#b9a9ca;">
                    {{ $user->email }}
                </p>

                <span class="badge bg-secondary">
                    {{ ucfirst($user->role ?? 'User') }}
                </span>

                <hr style="border-color:#59436f;">

                <p class="text-white mb-1">
                    <i class="bi bi-calendar3 me-2"></i>
                    Bergabung sejak
                </p>

                <p style="color:#c5a1ed;">
                    {{ $user->created_at
                        ? $user->created_at->format('d F Y')
                        : '-' }}
                </p>

            </div>

        </div>

        <!-- FORM EDIT PROFIL -->
        <div class="col-lg-8">

            <div class="profile-card">

                <h4 class="text-white fw-bold mb-4">
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit Informasi Profil
                </h4>

                <form action="{{ route('profile.update') }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label text-white">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $user->name) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $user->email) }}"
                               required>
                    </div>

                    <hr style="border-color:#59436f;">

                    <h5 class="text-white mb-3">
                        <i class="bi bi-lock me-2"></i>
                        Ubah Password
                    </h5>

                    <p style="color:#b9a9ca;">
                        Kosongkan jika tidak ingin mengubah password.
                    </p>

                    <div class="mb-3">
                        <label class="form-label text-white">
                            Password Baru
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               autocomplete="new-password"
                               placeholder="Minimal 8 karakter">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white">
                            Konfirmasi Password Baru
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               autocomplete="new-password"
                               placeholder="Ulangi password baru">
                    </div>

                    <button type="submit"
                            class="btn btn-purple w-100">
                        <i class="bi bi-save me-2"></i>
                        Simpan Perubahan
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<style>

.profile-card {
    background: #21182e;
    border: 1px solid #49365e;
    border-radius: 16px;
    padding: 25px;
    height: 100%;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: #7952a3;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto;
    color: white;
    font-size: 55px;
}

.profile-card .form-control {
    background: #30213f;
    border: 1px solid #59436f;
    color: white;
    padding: 12px;
}

.profile-card .form-control:focus {
    background: #30213f;
    color: white;
    border-color: #c5a1ed;
    box-shadow: 0 0 0 0.2rem rgba(197,161,237,.2);
}

.profile-card .form-control::placeholder {
    color: #b9a9ca;
}

.btn-purple {
    background: #7952a3;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 12px;
    font-weight: 600;
}

.btn-purple:hover {
    background: #9469bd;
    color: white;
}

</style>

@endsection
