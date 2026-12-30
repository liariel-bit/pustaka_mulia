@php $belumDibaca = auth()->user()->unreadNotifications()->count(); @endphp
<a href="{{ route('notifications.index') }}" aria-label="Notifikasi, {{ $belumDibaca }} belum dibaca"
   {{ $attributes->merge(['class' => 'relative inline-flex p-2 text-slate-700 hover:bg-slate-100']) }}>
    <x-icon name="bell" />
    @if ($belumDibaca > 0)
        <span class="absolute -right-1 -top-1 min-w-5 bg-rose-600 px-1 text-center text-xs font-semibold leading-5 text-white">{{ $belumDibaca > 99 ? '99+' : $belumDibaca }}</span>
    @endif
</a>
