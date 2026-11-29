<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Katalog Buku</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" class="mb-6 flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau penulis..."
                       class="w-full sm:w-72 rounded-md border-gray-300 shadow-sm">
                <select name="category" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <x-primary-button>Cari</x-primary-button>
            </form>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($books as $book)
                    <a href="{{ route('catalog.show', $book) }}"
                       class="block bg-white p-5 shadow-sm sm:rounded-lg hover:shadow-md transition">
                        <span class="inline-block rounded bg-indigo-100 px-2 py-0.5 text-xs text-indigo-700">
                            {{ $book->category->name }}
                        </span>
                        <h3 class="mt-2 font-semibold text-gray-900">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-600">{{ $book->author }}</p>
                        <p class="mt-3 text-sm {{ $book->stock > 0 ? 'text-green-700' : 'text-red-600' }}">
                            {{ $book->stock > 0 ? 'Stok: ' . $book->stock : 'Stok habis' }}
                        </p>
                    </a>
                @empty
                    <p class="text-gray-500">Buku tidak ditemukan.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $books->links() }}</div>
        </div>
    </div>
</x-app-layout>