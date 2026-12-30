@props(['loan'])

@php
    if ($loan->status === 'ditolak') {
        [$label, $warna] = ['Ditolak', 'border-slate-200 bg-slate-50 text-slate-600'];
    } elseif ($loan->status === 'dibatalkan') {
        [$label, $warna] = ['Dibatalkan', 'border-slate-200 bg-slate-50 text-slate-600'];
    } elseif ($loan->status === 'diajukan') {
        [$label, $warna] = ['Menunggu persetujuan', 'border-indigo-200 bg-indigo-50 text-indigo-700'];
    } elseif ($loan->status === 'siap_diambil') {
        [$label, $warna] = ['Siap diambil', 'border-green-200 bg-green-50 text-green-700'];
    } elseif (in_array($loan->status, ['hilang', 'rusak'])) {
        [$label, $warna] = [ucfirst($loan->status), 'border-rose-200 bg-rose-50 text-rose-700'];
    } elseif ($loan->status === 'dikembalikan' || $loan->return_date) {
        [$label, $warna] = ['Dikembalikan', 'border-green-200 bg-green-50 text-green-700'];
    } elseif ($loan->return_requested_at) {
        [$label, $warna] = ['Proses pengembalian', 'border-sky-200 bg-sky-50 text-sky-700'];
    } elseif ($loan->due_date && $loan->due_date->lt(today())) {
        [$label, $warna] = ['Terlambat', 'border-rose-200 bg-rose-50 text-rose-700'];
    } else {
        [$label, $warna] = ['Dipinjam', 'border-amber-200 bg-amber-50 text-amber-700'];
    }
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-medium {$warna}"]) }}>
    {{ $label }}
</span>
