@props(['item'])
<article class="flex flex-col rounded-xl border border-slate-200 bg-white p-4">
    <x-book-cover :book="$item" class="mx-auto w-32 sm:w-36" />
    <div class="mt-4 flex flex-1 flex-col">
        <p class="text-xs font-medium text-teal-700">{{ $item->category->name }}</p>
        <h3 class="mt-1 line-clamp-2 font-semibold leading-snug text-slate-900">{{ $item->title }}</h3>
        <p class="mt-0.5 line-clamp-1 text-sm text-slate-500">{{ $item->author }}</p>
        <div class="mt-3"><x-badge color="amber">{{ $item->perkiraan() }}</x-badge></div>
        {{ $slot }}
    </div>
</article>
