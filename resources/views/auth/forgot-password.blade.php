
<x-guest-layout>

    <h4 class="text-center mb-3">
        <i class="bi bi-key"></i>
        Lupa Password?
    </h4>

    <p class="text-muted-custom text-center mb-4">
        Masukkan email akun kamu. Kami akan mengirimkan
        tautan untuk membuat password baru.
    </p>

    @if(session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label class="form-label">Email Terdaftar</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com"
                   required autofocus>

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-purple w-100">
            <i class="bi bi-envelope me-2"></i>
            Kirim Link Reset Password
        </button>

    </form>

    <p class="text-center mt-4">
        <a href="{{ route('login') }}">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Login
        </a>
    </p>

</x-guest-layout>
