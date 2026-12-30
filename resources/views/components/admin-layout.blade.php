@props(['title' => null])
@php
    $items = [
        ['Dashboard', 'admin.dashboard', 'chart', 'admin.dashboard'],
        ['Buku', 'admin.books.index', 'book', 'admin.books.*'],
        ['Upcoming Titles', 'admin.upcoming.index', 'clock', 'admin.upcoming.*'],
        ['Kategori', 'admin.categories.index', 'tag', 'admin.categories.*'],
        ['Anggota', 'admin.members.index', 'users', 'admin.members.*'],
        ['Peminjaman', 'admin.loans.index', 'clock', 'admin.loans.*'],
        ['Laporan', 'admin.reports.index', 'chart', 'admin.reports.*'],
        ['Request buku', 'admin.requests.index', 'book', 'admin.requests.*'],
    ];
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head', ['title' => ($title ? $title.' - ' : '').'Panel admin Pustaka Mulia'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">
    <div x-show="sidebar" x-cloak class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" @click="sidebar = false"></div>

    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform lg:translate-x-0 print:hidden">
        <div class="flex h-16 items-center gap-2.5 border-b border-slate-100 px-5">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-700 text-white"><x-icon name="book" /></span>
            <div class="leading-tight">
                <p class="font-display text-lg font-semibold text-slate-900">Pustaka Mulia</p>
                <p class="text-xs text-slate-500">Panel admin</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3" aria-label="Menu admin">
            @foreach ($items as [$label, $route, $icon, $pattern])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-teal-50 text-teal-800' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <x-icon :name="$icon" class="h-5 w-5 {{ $active ? 'text-teal-700' : 'text-slate-400' }}" />
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="space-y-1 border-t border-slate-100 p-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100">
                <x-icon name="home" class="h-5 w-5 text-slate-400" /> Lihat situs
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100">
                    <x-icon name="logout" class="h-5 w-5 text-slate-400" /> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-64 print:pl-0">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8 print:hidden">
            <button type="button" @click="sidebar = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                <x-icon name="menu" />
            </button>
            <p class="hidden text-sm text-slate-500 lg:block">Selamat bekerja, {{ $user->name }}</p>
            <div class="flex items-center gap-2">
                <x-notification-bell class="mr-2" />
                <x-avatar :user="$user" class="h-8 w-8" />
                <span class="text-sm font-medium text-slate-700">{{ $user->name }}</span>
            </div>
        </header>

        <main class="mx-auto max-w-6xl p-4 sm:p-6 lg:p-8 print:max-w-none print:p-0">{{ $slot }}</main>
    </div>

    <x-toast />
    <x-confirm-modal />
</body>
</html>
