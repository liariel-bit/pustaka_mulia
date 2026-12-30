@props(['book'])
<a href="{{ route('catalog.show', $book) }}"
   class="group flex flex-col rounded-xl border border-slate-200 bg-white p-4 transition hover:border-teal-300 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
    <x-book-cover :book="$book" class="mx-auto w-32 sm:w-36" />
    <div class="mt-4 flex flex-1 flex-col">
        <p class="text-xs font-medium text-teal-700">{{ $book->category->name }}</p>
        <h3 class="mt-1 line-clamp-2 font-semibold leading-snug text-slate-900 group-hover:text-teal-800">{{ $book->title }}</h3>
        <p class="mt-0.5 line-clamp-1 text-sm text-slate-500">{{ $book->author }}</p>
        @if (($book->reviews_count ?? 0) > 0)
            <p class="mt-1.5 text-sm text-slate-700" aria-label="Rating {{ number_format($book->reviews_avg_rating, 1, ',') }} dari 5, {{ $book->reviews_count }} ulasan">
                <span class="text-amber-500" aria-hidden="true">{{ str_repeat('★', (int) round($book->reviews_avg_rating)) }}{{ str_repeat('☆', 5 - (int) round($book->reviews_avg_rating)) }}</span>
                {{ number_format($book->reviews_avg_rating, 1, ',') }} ({{ $book->reviews_count }})
            </p>
        @endif
        <div class="mt-3">
            @if ($book->stock > 0)
                <x-badge color="green">Tersedia ({{ $book->stock }})</x-badge>
            @else
                <x-badge color="red">Sedang dipinjam semua</x-badge>
            @endif
        </div>
    </div>
</a>
