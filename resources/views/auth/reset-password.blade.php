
<x-guest-layout>

    <h4 class="text-center mb-4">
        Buat Password Baru
    </h4>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $request->email) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password Baru</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan password baru"
                   required>

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>

            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi password baru"
                   required>
        </div>

        <button type="submit" class="btn btn-purple w-100">
            Simpan Password Baru
        </button>

    </form>

</x-guest-layout>
