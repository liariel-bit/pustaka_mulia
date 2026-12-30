<x-app-layout title="Katalog buku - Pustaka Mulia">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="['Beranda' => route('home'), 'Katalog' => null]" />
        <x-page-header title="Katalog buku" subtitle="Temukan buku berdasarkan judul, penulis, atau kategori." />

        <form method="GET" x-data="{ loading: false }" @submit="loading = true"
              class="mb-8 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4">
            <div class="w-full sm:w-72">
                <x-input-label for="q" value="Kata kunci" />
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Judul atau penulis"
                           class="w-full rounded-lg border-slate-300 py-2.5 pl-9 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                </div>
            </div>
            <div class="w-full sm:w-48">
                <x-input-label for="category" value="Kategori" />
                <x-select id="category" name="category">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </x-select>
            </div>
            <div class="w-full sm:w-40">
                <x-input-label for="sort" value="Urutkan" />
                <x-select id="sort" name="sort">
                    <option value="">Judul A-Z</option>
                    <option value="terbaru" @selected(request('sort') === 'terbaru')>Terbaru</option>
                </x-select>
            </div>
            <label class="flex items-center gap-2 pb-2.5 text-sm text-slate-700">
                <input type="checkbox" name="available" value="1" @checked(request('available')) class="rounded border-slate-300 text-teal-700 focus:ring-teal-600">
                Hanya yang tersedia
            </label>
            <div class="flex items-center gap-2">
                <x-submit-button>Terapkan</x-submit-button>
                @if (request()->hasAny(['q', 'category', 'available', 'sort']))
                    <a href="{{ route('catalog.index') }}" class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-100">Reset</a>
                @endif
            </div>
        </form>

        @if ($books->isEmpty())
            <x-empty-state icon="search" title="Buku tidak ditemukan" text="Coba kata kunci lain, atau hapus filter yang sedang aktif.">
                <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-teal-700 hover:underline">Tampilkan semua buku</a>
            </x-empty-state>
        @else
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
            <div class="mt-8">{{ $books->links('vendor.pagination.pustaka') }}</div>
        @endif
    </div>
</x-app-layout>
