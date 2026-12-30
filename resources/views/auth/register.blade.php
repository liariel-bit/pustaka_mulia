<x-guest-layout title="Daftar - Pustaka Mulia">
    <h1 class="font-display text-2xl font-semibold text-slate-900">Buat akun baru</h1>
    <p class="mt-1 text-sm text-slate-600">Daftar gratis untuk mulai meminjam buku.</p>

    <form method="POST" action="{{ route('register') }}" x-data="{ loading: false }" @submit="loading = true" class="mt-6 space-y-5">
        @csrf
        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" name="password" type="password" required autocomplete="new-password" />
            <p class="mt-1.5 text-xs text-slate-500">Minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div>
            <x-input-label for="password_confirmation" value="Ulangi kata sandi" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>
        <x-submit-button class="w-full">Buat akun</x-submit-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-medium text-teal-700 hover:underline">Masuk</a>
    </p>
</x-guest-layout>
