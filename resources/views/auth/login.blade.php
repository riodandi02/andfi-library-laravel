<x-guest-layout>
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="font-size: 1.85rem; letter-spacing: -0.4px;">Login</h2>
        <p class="mb-0" style="font-size: 0.85rem; color: rgba(255, 255, 255, 0.78);">Masuk ke Sistem Informasi Perpustakaan</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success py-2 small rounded-3 mb-3">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input-colorshift" placeholder="Email address" required autofocus autocomplete="username">
            @error('email')
                <div class="text-warning small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <input id="password" type="password" name="password" class="input-colorshift" placeholder="Password" required autocomplete="current-password">
            @error('password')
                <div class="text-warning small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Keep me logged in -->
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember_me" style="cursor: pointer;">
            <label class="form-check-label" for="remember_me" style="font-size: 0.8rem; color: rgba(255, 255, 255, 0.8); cursor: pointer;">
                Keep me logged in
            </label>
        </div>

        <!-- Tombol Log in Oranye -->
        <button type="submit" class="btn-colorshift mb-3">
            Log in
        </button>

        <!-- Link Daftar Anggota -->
        <div class="text-center">
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="link-orange">Belum punya akun? Daftar Anggota</a>
            @endif
        </div>
    </form>
</x-guest-layout>