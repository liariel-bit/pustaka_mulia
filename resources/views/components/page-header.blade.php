@props(['title', 'subtitle' => null])
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="font-display text-2xl font-semibold text-slate-900 sm:text-3xl">{{ $title }}</h1>
        @if ($subtitle) <p class="mt-1 text-sm text-slate-600">{{ $subtitle }}</p> @endif
    </div>
    @if ($slot->isNotEmpty()) <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div> @endif
</div>
