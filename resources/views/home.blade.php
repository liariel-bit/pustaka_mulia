<x-app-layout title="Pustaka - Perpustakaan digital">
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-20">
            <div>
                <h1 class="font-display text-4xl font-semibold leading-tight text-slate-900 sm:text-5xl">Temukan buku berikutnya yang ingin kamu baca.</h1>
                <p class="mt-4 max-w-lg text-lg text-slate-600">Cari judul atau penulis, cek ketersediaannya, lalu pinjam tanpa antre.</p>

                <form action="{{ route('catalog.index') }}" method="GET" role="search" class="mt-8 flex max-w-xl flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                        <input type="search" name="q" placeholder="Judul buku atau nama penulis" aria-label="Cari buku"
                               class="w-full rounded-lg border-slate-300 py-3.5 pl-11 text-base shadow-sm placeholder:text-slate-400 focus:border-teal-600 focus:ring-teal-600">
                    </div>
                    <button type="submit" class="rounded-lg bg-teal-700 px-6 py-3.5 text-base font-semibold text-white shadow-sm hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2">Cari buku</button>
                </form>

                @if ($categories->isNotEmpty())
                    <div class="mt-5 flex flex-wrap items-center gap-2 text-sm">
                        <span class="text-slate-500">Jelajahi kategori:</span>
                        @foreach ($categories as $category)
                            <a href="{{ route('catalog.index', ['category' => $category->id]) }}"
                               class="rounded-full border border-slate-200 px-3 py-1 text-slate-700 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-800">{{ $category->name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($latest->count() >= 3)
                <div class="relative mx-auto hidden h-80 w-full max-w-md lg:block" aria-hidden="true">
                    <x-book-cover :book="$latest[0]" class="absolute left-0 top-10 w-40 -rotate-6" />
                    <x-book-cover :book="$latest[1]" class="absolute left-1/2 top-0 z-10 w-44 -translate-x-1/2" />
                    <x-book-cover :book="$latest[2]" class="absolute right-0 top-12 w-40 rotate-6" />
                </div>
            @endif
        </div>
    </section>

    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto grid max-w-7xl grid-cols-3 divide-x divide-slate-200 px-4 sm:px-6 lg:px-8">
            @foreach ([[$stats['books'], 'judul buku'], [$stats['members'], 'anggota terdaftar'], [$stats['loans'], 'peminjaman tercatat']] as [$n, $l])
                <div class="px-3 py-6 text-center">
                    <p class="font-display text-3xl font-semibold text-teal-800">{{ number_format($n, 0, ',', '.') }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ $l }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between gap-4">
            <h2 class="font-display text-2xl font-semibold text-slate-900">Baru ditambahkan</h2>
            <a href="{{ route('catalog.index', ['sort' => 'terbaru']) }}" class="text-sm font-medium text-teal-700 hover:underline">Lihat semua buku</a>
        </div>
        @if ($latest->isEmpty())
            <x-empty-state icon="book" title="Belum ada buku" text="Koleksi akan tampil di sini setelah admin menambahkan buku." />
        @else
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($latest as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        @endif
    </section>

    @if ($popular->where('loans_count', '>', 0)->isNotEmpty())
        <section class="border-t border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <h2 class="font-display text-2xl font-semibold text-slate-900">Paling sering dipinjam</h2>
                <ol class="mt-6 grid gap-4 md:grid-cols-2">
                    @foreach ($popular->where('loans_count', '>', 0) as $book)
                        <li>
                            <a href="{{ route('catalog.show', $book) }}" class="flex items-center gap-4 rounded-xl border border-slate-200 p-4 hover:border-teal-300 hover:bg-teal-50/40">
                                <span class="font-display w-6 text-center text-xl font-semibold text-teal-700">{{ $loop->iteration }}</span>
                                <x-book-cover :book="$book" :compact="true" class="w-12" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-slate-900">{{ $book->title }}</p>
                                    <p class="truncate text-sm text-slate-500">{{ $book->author }}</p>
                                </div>
                                <span class="shrink-0 text-sm text-slate-500">{{ $book->loans_count }}x dipinjam</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @guest
        <section class="bg-teal-800">
            <div class="mx-auto flex max-w-7xl flex-col items-start gap-6 px-4 py-12 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <div>
                    <h2 class="font-display text-2xl font-semibold text-white">Siap meminjam buku pertamamu?</h2>
                    <p class="mt-1 text-teal-100">Buat akun gratis, lalu pinjam langsung dari katalog.</p>
                </div>
                <a href="{{ route('register') }}" class="rounded-lg bg-white px-6 py-3 text-sm font-semibold text-teal-800 hover:bg-teal-50">Buat akun</a>
            </div>
        </section>
    @endguest
</x-app-layout>
