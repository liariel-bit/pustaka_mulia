@props(['value'])
{{ $value ? \Illuminate\Support\Carbon::parse($value)->translatedFormat('d M Y') : '-' }}
