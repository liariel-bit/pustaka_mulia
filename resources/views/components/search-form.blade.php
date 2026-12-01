@props(['placeholder' => 'Cari...'])
<form method="GET" role="search" class="relative w-full sm:w-80">
    @foreach (request()->only('sort', 'dir', 'status', 'category') as $k => $v)
        @if ($v) <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endif
    @endforeach
    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}"
           class="w-full rounded-lg border-slate-300 py-2.5 pl-9 text-sm shadow-sm placeholder:text-slate-400 focus:border-teal-600 focus:ring-teal-600">
</form>
