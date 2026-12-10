<x-guest-layout>
    <div class="mb-3">
        <h2 class="fw-bold mb-1" style="font-size: 1.65rem; letter-spacing: -0.4px;">Daftar Anggota</h2>
        <p class="mb-0" style="font-size: 0.82rem; color: rgba(255, 255, 255, 0.78);">Buat akun baru Andfi Library</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-2">
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="input-colorshift" placeholder="Nama lengkap" required autofocus>
            @error('name')
                <div class="text-warning small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input-colorshift" placeholder="Email address" required>
            @error('email')
                <div class="text-warning small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <input id="password" type="password" name="password" class="input-colorshift" placeholder="Password (min. 8 karakter)" required>
            @error('password')
                <div class="text-warning small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <input id="password_confirmation" type="password" name="password_confirmation" class="input-colorshift" placeholder="Konfirmasi password" required>
            @error('password_confirmation')
                <div class="text-warning small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-colorshift mb-2">
            Daftar Sekarang
        </button>

        <div class="text-center">
            <a href="{{ route('login') }}" class="link-orange">Sudah punya akun? Log in di sini</a>
        </div>
    </form>
</x-guest-layout>