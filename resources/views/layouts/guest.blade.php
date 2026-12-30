<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head', ['title' => $attributes->get('title') ?? 'Pustaka Mulia'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2.5">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-700 text-white"><x-icon name="book" class="h-6 w-6" /></span>
            <span class="font-display text-2xl font-semibold text-slate-900">Pustaka Mulia</span>
        </a>
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            {{ $slot }}
        </div>
        <a href="{{ route('catalog.index') }}" class="mt-6 text-sm text-slate-500 hover:text-teal-700">Lihat katalog tanpa masuk</a>
    </div>
    <x-toast />
</body>
</html>
