@php
    $messages = collect([['success', session('success')], ['error', session('error')]])->filter(fn ($m) => $m[1])->values();
@endphp
@if ($messages->isNotEmpty())
    <div class="pointer-events-none fixed inset-x-0 top-4 z-[60] flex flex-col items-center gap-2 px-4 sm:items-end sm:pr-6">
        @foreach ($messages as [$type, $text])
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4500)" x-show="show"
                 x-transition.opacity.duration.300ms role="status"
                 class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border bg-white p-4 shadow-lg {{ $type === 'success' ? 'border-green-200' : 'border-rose-200' }}">
                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $type === 'success' ? 'bg-green-100 text-green-700' : 'bg-rose-100 text-rose-700' }}">
                    <x-icon :name="$type === 'success' ? 'check' : 'alert'" class="h-4 w-4" />
                </span>
                <p class="flex-1 text-sm text-slate-700">{{ $text }}</p>
                <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600" aria-label="Tutup">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endforeach
    </div>
@endif
