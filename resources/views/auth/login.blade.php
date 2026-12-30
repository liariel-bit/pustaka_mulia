<x-guest-layout title="Masuk - Pustaka Mulia">
    <h1 class="font-display text-2xl font-semibold text-slate-900">Masuk ke akunmu</h1>
    <p class="mt-1 text-sm text-slate-600">Gunakan email dan kata sandi yang terdaftar.</p>

    <x-auth-session-status class="mt-4 text-sm text-green-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ loading: false }" @submit="loading = true" class="mt-6 space-y-5">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" name="password" type="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal-700 focus:ring-teal-600">
                Ingat saya
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-teal-700 hover:underline">Lupa kata sandi?</a>
            @endif
        </div>
        <x-submit-button class="w-full">Masuk</x-submit-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-teal-700 hover:underline">Daftar sekarang</a>
    </p>
</x-guest-layout>
