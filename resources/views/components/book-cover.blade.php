@props(['book', 'compact' => false])
@php
    $palettes = [
        'from-teal-700 to-teal-900',
        'from-amber-600 to-amber-800',
        'from-slate-600 to-slate-800',
        'from-rose-700 to-rose-900',
        'from-indigo-600 to-indigo-800',
        'from-emerald-700 to-emerald-900',
    ];
    $palette = $palettes[$book->id % count($palettes)];
@endphp
<div {{ $attributes->merge(['class' => 'aspect-[3/4] shrink-0 overflow-hidden rounded-l-sm rounded-r-lg shadow-md ring-1 ring-black/5']) }}>
    <div class="relative h-full w-full">
        @if ($book->cover)
            <img src="{{ asset('storage/'.$book->cover) }}" alt="Sampul {{ $book->title }}" class="h-full w-full object-cover" loading="lazy">
        @elseif ($compact)
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br {{ $palette }} pl-1 text-white">
                <span class="font-display text-lg font-semibold">{{ mb_strtoupper(mb_substr($book->title, 0, 1)) }}</span>
            </div>
        @else
            <div class="flex h-full w-full flex-col justify-between bg-gradient-to-br {{ $palette }} p-4 pl-6 text-white">
                <span class="font-display line-clamp-5 text-base font-semibold leading-snug">{{ $book->title }}</span>
                <span class="line-clamp-1 text-xs text-white/75">{{ $book->author }}</span>
            </div>
        @endif
        <div class="pointer-events-none absolute inset-y-0 left-0 w-2 bg-gradient-to-r from-black/30 to-transparent"></div>
    </div>
</div>
