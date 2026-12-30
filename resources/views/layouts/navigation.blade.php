@php
    $user = auth()->user();
    $links = [
        ['Beranda', route('home'), request()->routeIs('home')],
        ['Katalog', route('catalog.index'), request()->routeIs('catalog.*')],
        ['Upcoming', route('upcoming.index'), request()->routeIs('upcoming.*')],
    ];
    if ($user) {
        $links[] = ['Request buku', route('requests.index'), request()->routeIs('requests.*')];
        $links[] = ['Dashboard', route('dashboard'), request()->routeIs('dashboard')];
        if ($user->isAdmin()) {
            $links[] = ['Panel admin', route('admin.dashboard'), request()->routeIs('admin.*')];
        }
    }
    $linkClass = fn ($active) => $active
        ? 'bg-teal-50 text-teal-800'
        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur" aria-label="Navigasi utama">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-700 text-white"><x-icon name="book" /></span>
                <span class="font-display whitespace-nowrap text-xl font-semibold text-slate-900">Pustaka Mulia</span>
            </a>
            <div class="hidden items-center gap-1 xl:flex">
                @foreach ($links as [$label, $url, $active])
                    <a href="{{ $url }}" @if ($active) aria-current="page" @endif
                       class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium transition {{ $linkClass($active) }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        <div class="hidden items-center gap-3 xl:flex">
            @auth
                <x-notification-bell />
                <div x-data="{ o: false }" class="relative" @click.outside="o = false" @keydown.escape.window="o = false">
                    <button type="button" @click="o = !o" class="flex items-center gap-2 rounded-full py-1 pl-1 pr-3 hover:bg-slate-100" :aria-expanded="o">
                        <x-avatar :user="$user" class="h-8 w-8" />
                        <span class="max-w-40 truncate text-sm font-medium text-slate-700">{{ $user->name }}</span>
                        <x-icon name="chevron-down" class="h-4 w-4 text-slate-400" />
                    </button>
                    <div x-show="o" x-cloak x-transition.opacity class="absolute right-0 mt-2 w-52 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">Profil saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-100">Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">Daftar</a>
            @endauth
        </div>

        <div class="flex items-center gap-2 xl:hidden">
            @auth <x-notification-bell /> @endauth
            <button type="button" @click="open = !open" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100" aria-label="Buka menu">
                <x-icon name="menu" x-show="!open" />
                <x-icon name="x" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak class="border-t border-slate-200 bg-white px-4 py-3 xl:hidden">
        @foreach ($links as [$label, $url, $active])
            <a href="{{ $url }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium {{ $linkClass($active) }}">{{ $label }}</a>
        @endforeach
        <div class="mt-2 border-t border-slate-100 pt-2">
            @auth
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100">Profil saya</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full rounded-lg px-3 py-2.5 text-left text-sm text-slate-700 hover:bg-slate-100">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100">Masuk</a>
                <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-teal-700 hover:bg-teal-50">Daftar</a>
            @endauth
        </div>
    </div>
</nav>
