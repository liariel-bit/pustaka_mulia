<x-app-layout :title="$book->title.' - Pustaka'">
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="['Katalog' => route('catalog.index'), $book->category->name => route('catalog.index', ['category' => $book->category_id]), \Illuminate\Support\Str::limit($book->title, 40) => null]" />

        <div class="grid gap-10 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 md:grid-cols-[14rem_1fr]">
            <x-book-cover :book="$book" class="mx-auto w-48 md:w-full" />

            <div>
                <x-badge color="teal">{{ $book->category->name }}</x-badge>
                <h1 class="font-display mt-3 text-3xl font-semibold leading-tight text-slate-900">{{ $book->title }}</h1>
                <p class="mt-1 text-lg text-slate-600">oleh {{ $book->author }}</p>

                <div class="mt-4">
                    @if ($book->stock > 0)
                        <x-badge color="green">Tersedia, sisa {{ $book->stock }} buku</x-badge>
                    @else
                        <x-badge color="red">Sedang dipinjam semua</x-badge>
                    @endif
                </div>

                <dl class="mt-6 grid grid-cols-[7rem_1fr] gap-y-2.5 border-t border-slate-100 pt-6 text-sm">
                    <dt class="text-slate-500">Penerbit</dt><dd class="text-slate-800">{{ $book->publisher ?? '-' }}</dd>
                    <dt class="text-slate-500">Tahun terbit</dt><dd class="text-slate-800">{{ $book->year ?? '-' }}</dd>
                    <dt class="text-slate-500">ISBN</dt><dd class="text-slate-800">{{ $book->isbn ?? '-' }}</dd>
                </dl>

                @if ($book->description)
                    <p class="mt-6 max-w-prose leading-relaxed text-slate-700">{{ $book->description }}</p>
                @endif

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        @if ($book->stock > 0)
                            @if (Route::has('loans.store'))
                                <form method="POST" action="{{ route('loans.store') }}" x-data="{ loading: false }" @submit="loading = true">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <x-submit-button>Pinjam buku ini</x-submit-button>
                                </form>
                            @else
                                <button type="button" disabled class="cursor-not-allowed rounded-lg bg-slate-200 px-6 py-2.5 text-sm font-semibold text-slate-500">Pinjam buku ini</button>
                                <p class="text-sm text-slate-500">Fitur peminjaman segera tersedia.</p>
                            @endif
                        @else
                            <button type="button" disabled class="cursor-not-allowed rounded-lg bg-slate-200 px-6 py-2.5 text-sm font-semibold text-slate-500">Stok habis</button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Masuk untuk meminjam</a>
                    @endauth
                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke katalog
                    </a>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-12">
                <h2 class="font-display text-xl font-semibold text-slate-900">Buku serupa</h2>
                <div class="mt-5 grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ($related as $item)
                        <x-book-card :book="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
