<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Buku</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h3>
                <p class="text-gray-600">oleh {{ $book->author }}</p>

                <dl class="mt-6 grid grid-cols-3 gap-y-2 text-sm">
                    <dt class="text-gray-500">Kategori</dt><dd class="col-span-2">{{ $book->category->name }}</dd>
                    <dt class="text-gray-500">Penerbit</dt><dd class="col-span-2">{{ $book->publisher ?? '-' }}</dd>
                    <dt class="text-gray-500">Tahun</dt><dd class="col-span-2">{{ $book->year ?? '-' }}</dd>
                    <dt class="text-gray-500">ISBN</dt><dd class="col-span-2">{{ $book->isbn ?? '-' }}</dd>
                    <dt class="text-gray-500">Stok</dt><dd class="col-span-2">{{ $book->stock }}</dd>
                </dl>

                @if ($book->description)
                    <p class="mt-6 text-gray-700">{{ $book->description }}</p>
                @endif

                <a href="{{ route('catalog.index') }}" class="mt-6 inline-block text-sm text-indigo-600 hover:underline">
                    &larr; Kembali ke katalog
                </a>
            </div>
        </div>
    </div>
</x-app-layout>