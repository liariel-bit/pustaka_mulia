@props(['disabled' => false])
<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-lg border-slate-300 bg-white text-sm shadow-sm placeholder:text-slate-400 focus:border-teal-600 focus:ring-teal-600 disabled:bg-slate-100']) }}>
