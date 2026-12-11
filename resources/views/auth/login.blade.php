
<x-guest-layout>

    <h4 class="text-center mb-4">Login PustakaFarrel</h4>

    @if(session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="Masukkan email"
                   required autofocus>

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan password"
                   required>

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div class="form-check">
                <input type="checkbox"
                       name="remember"
                       id="remember"
                       class="form-check-input">

                <label for="remember" class="form-check-label text-muted-custom">
                    Ingat Saya
                </label>
            </div>

            <a href="{{ route('password.request') }}">
                Lupa Password?
            </a>

        </div>

        <button type="submit" class="btn btn-purple w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Login
        </button>

    </form>

    <p class="text-center mt-4 text-muted-custom">
        Belum memiliki akun?
        <a href="{{ route('register') }}">Daftar Sekarang</a>
    </p>

</x-guest-layout>
