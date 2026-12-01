@props(['loan'])
@php
    $overdue = $loan->status === 'dipinjam' && \Illuminate\Support\Carbon::parse($loan->due_date)->endOfDay()->isPast();
@endphp
@if ($loan->status === 'dikembalikan')
    <x-badge color="green">Dikembalikan</x-badge>
@elseif ($overdue)
    <x-badge color="red">Terlambat</x-badge>
@else
    <x-badge color="amber">Dipinjam</x-badge>
@endif
