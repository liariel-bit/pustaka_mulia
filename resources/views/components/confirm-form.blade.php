@props([
    'action',
    'method' => 'POST',
    'title' => 'Yakin?',
    'message' => null,
    'confirmText' => 'Ya, lanjutkan',
    'variant' => 'primary',
])

@php
    $warnaTombol = $variant === 'danger'
        ? 'bg-red-600 hover:bg-red-700 focus-visible:ring-red-600'
        : 'bg-teal-700 hover:bg-teal-800 focus-visible:ring-teal-600';
    $warnaIkon = $variant === 'danger'
        ? 'bg-red-50 text-red-600'
        : 'bg-teal-50 text-teal-700';
@endphp

<div x-data="{ open: false, loading: false }" class="inline-block">
    <button type="button" @click="open = true" {{ $attributes }}>
        {{ $slot }}
    </button>

    <template x-teleport="body">
        <div x-show="open" style="display: none"
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             @keydown.escape.window="open = false">

            <div x-show="open" x-transition.opacity.duration.200ms
                 class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"
                 @click="open = false"></div>

            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 role="dialog" aria-modal="true"
                 class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

                <div class="flex items-start gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $warnaIkon }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-semibold text-slate-900">{{ $title }}</h3>
                        @if ($message)
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $message }}</p>
                        @endif
                    </div>
                </div>

                <form method="POST" action="{{ $action }}" @submit="loading = true" class="mt-6">
                    @csrf
                    @unless (strtoupper($method) === 'POST')
                        @method($method)
                    @endunless

                    {{-- isian tambahan, misalnya alasan penolakan --}}
                    @isset($fields) <div class="mb-6 text-left">{{ $fields }}</div> @endisset

                    <div class="flex justify-end gap-3">
                    <button type="button" @click="open = false"
                            class="rounded-lg px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Batal
                    </button>
                    <button type="submit" :disabled="loading"
                            class="rounded-lg px-5 py-2.5 text-sm font-semibold text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-60 {{ $warnaTombol }}">
                        <span x-show="!loading">{{ $confirmText }}</span>
                        <span x-show="loading" style="display: none">Memproses...</span>
                    </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
