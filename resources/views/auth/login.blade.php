<x-guest-layout>
    <x-slot name="title">Masuk</x-slot>

    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-zinc-700">Akses Akun</p>
        <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-normal tracking-tight text-black">Masuk ke Akun Anda</h1>
        <p class="mt-2 text-xs text-zinc-600 leading-relaxed">
            Lanjutkan pemesanan dengan alamat tersimpan dan pantau progres pengiriman secara langsung di halaman akun Anda.
        </p>
    </div>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-2" type="email" name="email" :value="old('email')"
                          placeholder="nama@email.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-zinc-700 hover:text-black underline underline-offset-4 transition">
                        Lupa password?
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="mt-2" type="password" name="password"
                          placeholder="Masukkan password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2.5 cursor-pointer">
            <input id="remember_me" type="checkbox" name="remember"
                   class="w-4 h-4 rounded-none border-zinc-400 text-black focus:ring-black focus:ring-offset-0">
            <span class="text-xs font-medium text-zinc-700">Ingat saya</span>
        </label>

        <x-primary-button class="w-full">
            Masuk
        </x-primary-button>
    </form>

    <p class="mt-8 text-xs text-zinc-600 text-center">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-black underline underline-offset-4">Daftar sebagai customer</a>
    </p>
</x-guest-layout>
