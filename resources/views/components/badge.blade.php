@props(['color' => 'slate'])
@php
    $map = [
        'green' => 'bg-green-50 text-green-700 ring-green-600/20',
        'amber' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
        'red' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        'teal' => 'bg-teal-50 text-teal-800 ring-teal-600/20',
        'slate' => 'bg-slate-100 text-slate-700 ring-slate-500/20',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset '.($map[$color] ?? $map['slate'])]) }}>{{ $slot }}</span>
