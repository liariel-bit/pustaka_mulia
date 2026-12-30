@props(['loan'])
@if ($loan->dendaBerjalan() > 0)
    <span class="whitespace-nowrap font-medium text-rose-700"><x-rupiah :value="$loan->dendaBerjalan()" /></span>
    <span class="block text-xs text-slate-500">telat {{ $loan->hariTerlambat() }} hari</span>
@elseif ($loan->fine > 0)
    <span class="whitespace-nowrap"><x-rupiah :value="$loan->fine" /></span>
    @if ($loan->replacement_fee > 0)
        <span class="block text-xs text-slate-500">termasuk ganti buku <x-rupiah :value="$loan->replacement_fee" /></span>
    @endif
    <span class="mt-1 block">
        <x-badge :color="$loan->fine_paid_at ? 'green' : 'red'" class="whitespace-nowrap">{{ $loan->fine_paid_at ? 'Lunas' : 'Belum lunas' }}</x-badge>
    </span>
@else
    -
@endif
