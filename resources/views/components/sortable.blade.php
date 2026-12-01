@props(['field', 'label'])
@php
    $current = request('sort');
    $dir = request('dir', 'asc');
    $next = ($current === $field && $dir === 'asc') ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort' => $field, 'dir' => $next, 'page' => null]);
@endphp
<th scope="col" class="px-4 py-3 font-medium" @if ($current === $field) aria-sort="{{ $dir === 'asc' ? 'ascending' : 'descending' }}" @endif>
    <a href="{{ $url }}" class="inline-flex items-center gap-1 hover:text-slate-900">
        {{ $label }}
        @if ($current === $field)
            <x-icon :name="$dir === 'asc' ? 'chevron-up' : 'chevron-down'" class="h-3.5 w-3.5 text-teal-700" />
        @endif
    </a>
</th>
