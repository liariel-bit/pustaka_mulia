@props(['icon' => 'inbox', 'title', 'text' => null])
<div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500"><x-icon :name="$icon" class="h-6 w-6" /></span>
    <h3 class="mt-4 font-semibold text-slate-900">{{ $title }}</h3>
    @if ($text) <p class="mt-1 max-w-sm text-sm text-slate-600">{{ $text }}</p> @endif
    @if ($slot->isNotEmpty()) <div class="mt-5">{{ $slot }}</div> @endif
</div>
