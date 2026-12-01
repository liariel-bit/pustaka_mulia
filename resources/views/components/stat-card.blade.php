@props(['label', 'value', 'icon', 'tone' => 'teal'])
@php
    $tones = [
        'teal' => 'bg-teal-50 text-teal-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'rose' => 'bg-rose-50 text-rose-700',
        'slate' => 'bg-slate-100 text-slate-700',
    ];
@endphp
<div class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5">
    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg {{ $tones[$tone] ?? $tones['teal'] }}"><x-icon :name="$icon" class="h-6 w-6" /></span>
    <div>
        <p class="text-sm text-slate-500">{{ $label }}</p>
        <p class="text-2xl font-semibold text-slate-900">{{ $value }}</p>
    </div>
</div>
