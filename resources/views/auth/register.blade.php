<x-guest-layout>
    <x-slot name="title">Daftar</x-slot>

    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-zinc-700">Keanggotaan Customer</p>
        <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-normal tracking-tight text-black">Buat Akun Baru</h1>
        <p class="mt-2 text-xs text-zinc-600 leading-relaxed">
            Lengkapi profil dan alamat pengiriman Anda sekali saja untuk checkout otomatis dan pelacakan pesanan real-time.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" class="mt-2" type="text" name="name" :value="old('name')"
                          placeholder="Nama lengkap Anda" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" class="mt-2" type="email" name="email" :value="old('email')"
                              placeholder="nama@email.com" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="phone" value="Nomor WhatsApp / HP" />
                <x-text-input id="phone" class="mt-2 tabular-nums" type="text" name="phone" :value="old('phone')"
                              placeholder="08xxxxxxxxxx" required autocomplete="tel" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
        </div>

        <div>
            <x-input-label for="address" value="Alamat Lengkap Pengiriman" />
            <textarea id="address" name="address" rows="2" required
                      placeholder="Nama jalan, nomor rumah, RT/RW, patokan..."
                      class="mt-2 w-full rounded-none border border-zinc-300 bg-white px-4 py-3 text-sm text-black placeholder:text-zinc-400 focus:border-black focus:ring-0 transition">{{ old('address') }}</textarea>
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <x-input-label for="city" value="Kota / Kecamatan" />
                <x-text-input id="city" class="mt-2" type="text" name="city" :value="old('city')"
                              placeholder="Telukbetung Selatan, Bandar Lampung" required />
                <x-input-error :messages="$errors->get('city')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="postal_code" value="Kode Pos" />
                <x-text-input id="postal_code" class="mt-2 tabular-nums" type="text" name="postal_code" :value="old('postal_code')"
                              placeholder="35223" required />
                <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="password" value="Password" />
                <x-text-input id="password" class="mt-2" type="password" name="password"
                              placeholder="Min. 8 karakter" required autocomplete="new-password" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi" />
                <x-text-input id="password_confirmation" class="mt-2" type="password" name="password_confirmation"
                              placeholder="Ulangi password" required autocomplete="new-password" />
            </div>
        </div>
        <x-input-error :messages="array_merge($errors->get('password'), $errors->get('password_confirmation'))" class="-mt-2" />

        <x-primary-button class="w-full">
            Daftar &amp; Verifikasi Alamat
        </x-primary-button>
    </form>

    <p class="mt-8 text-xs text-zinc-600 text-center">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-black underline underline-offset-4">Masuk</a>
    </p>
</x-guest-layout>
