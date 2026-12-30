<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head', ['title' => $attributes->get('title') ?? 'Pustaka Mulia'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">
    @include('layouts.navigation')

    @isset($header)
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">{{ $header }}</div>
        </header>
    @endisset

    <main class="flex-1">{{ $slot }}</main>

    @include('layouts.footer')
    <x-toast />
</body>
</html>
