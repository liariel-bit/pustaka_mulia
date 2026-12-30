<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Pustaka Mulia' }}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
    [x-cloak] { display: none !important; }
    body { font-family: 'DotGothic16', ui-sans-serif, system-ui, sans-serif; }
    .font-display { font-family: 'VT323', monospace; font-weight: 400; letter-spacing: 0.01em; }
    @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
</style>
