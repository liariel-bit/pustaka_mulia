@props(['user'])
@if ($user->avatar)
    <img src="{{ asset('storage/'.$user->avatar) }}" alt="" {{ $attributes->merge(['class' => 'shrink-0 rounded-full object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => 'flex shrink-0 items-center justify-center rounded-full bg-teal-100 text-sm font-semibold text-teal-800']) }}>{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
@endif
