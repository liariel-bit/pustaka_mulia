@props(['items' => []])
<nav aria-label="Breadcrumb" class="mb-4 text-sm">
    <ol class="flex flex-wrap items-center gap-1.5 text-slate-500">
        @foreach ($items as $label => $url)
            @if (! $loop->first)
                <li aria-hidden="true"><x-icon name="chevron-right" class="h-3.5 w-3.5" /></li>
            @endif
            <li>
                @if ($url)
                    <a href="{{ $url }}" class="hover:text-teal-700">{{ $label }}</a>
                @else
                    <span class="font-medium text-slate-800" aria-current="page">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
