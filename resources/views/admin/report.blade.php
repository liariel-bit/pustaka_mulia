<x-admin-layout title="Laporan">
    @php $namaBulan = $awal->translatedFormat('F Y'); @endphp
    <div class="print:hidden">
        <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Laporan' => null]" />
    </div>
    <x-page-header :title="'Laporan '.$namaBulan" subtitle="Peminjaman dan denda perpustakaan Pustaka Mulia.">
        <form method="GET" class="flex items-center gap-2 print:hidden">
            <label for="bulan" class="sr-only">Bulan</label>
            <input id="bulan" type="month" name="bulan" value="{{ $awal->format('Y-m') }}" placeholder="2026-12" pattern="\d{4}-\d{2}" class="rounded-lg border-slate-300 text-sm">
            <button class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Tampilkan</button>
        </form>
        <a href="{{ route('admin.reports.excel', ['bulan' => $awal->format('Y-m')]) }}" class="border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 print:hidden">Ekspor Excel</a>
        <button type="button" onclick="window.print()" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800 print:hidden">Cetak / PDF</button>
    </x-page-header>

    <div class="grid grid-cols-2 gap-4 xl:grid-cols-5 print:grid-cols-5">
        @foreach ([
            ['Peminjaman', $loans->count()],
            ['Dikembalikan', $returned],
            ['Hilang / rusak', $lostOrDamaged],
            ['Denda tercatat', 'Rp'.number_format($fineTotal, 0, ',', '.')],
            ['Denda dibayar bulan ini', 'Rp'.number_format($finePaid, 0, ',', '.')],
        ] as [$label, $nilai])
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $nilai }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mb-3 mt-8 font-semibold text-slate-900">Peminjaman</h2>
    @if ($loans->isEmpty())
        <p class="text-sm text-slate-500">Tidak ada peminjaman pada {{ $namaBulan }}.</p>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs">
                    <tr>
                        <th class="px-3 py-2 font-medium">No</th>
                        <th class="px-3 py-2 font-medium">Anggota</th>
                        <th class="px-3 py-2 font-medium">NIM</th>
                        <th class="px-3 py-2 font-medium">Buku</th>
                        <th class="px-3 py-2 font-medium">Pinjam</th>
                        <th class="px-3 py-2 font-medium">Jatuh tempo</th>
                        <th class="px-3 py-2 font-medium">Kembali</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($loans as $loan)
                        <tr>
                            <td class="px-3 py-2">{{ $loop->iteration }}</td>
                            <td class="px-3 py-2">{{ $loan->user->name }}</td>
                            <td class="px-3 py-2">{{ $loan->nim ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $loan->book->title }}</td>
                            <td class="whitespace-nowrap px-3 py-2"><x-date :value="$loan->loan_date" /></td>
                            <td class="whitespace-nowrap px-3 py-2"><x-date :value="$loan->due_date" /></td>
                            <td class="whitespace-nowrap px-3 py-2">@if (in_array($loan->status, ['hilang', 'rusak'])) {{ ucfirst($loan->status) }} @elseif ($loan->return_date)<x-date :value="$loan->return_date" />@else Belum @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <h2 class="mb-3 mt-8 font-semibold text-slate-900">Denda</h2>
    @if ($fines->isEmpty())
        <p class="text-sm text-slate-500">Tidak ada denda dari pengembalian pada {{ $namaBulan }}.</p>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs">
                    <tr>
                        <th class="px-3 py-2 font-medium">No</th>
                        <th class="px-3 py-2 font-medium">Anggota</th>
                        <th class="px-3 py-2 font-medium">Buku</th>
                        <th class="px-3 py-2 font-medium">Kembali</th>
                        <th class="px-3 py-2 font-medium">Status</th>
                        <th class="px-3 py-2 text-right font-medium">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($fines as $loan)
                        <tr>
                            <td class="px-3 py-2">{{ $loop->iteration }}</td>
                            <td class="px-3 py-2">{{ $loan->user->name }}</td>
                            <td class="px-3 py-2">{{ $loan->book->title }} @if ($loan->status !== 'dikembalikan') ({{ $loan->status }}) @endif</td>
                            <td class="whitespace-nowrap px-3 py-2"><x-date :value="$loan->return_date" /></td>
                            <td class="px-3 py-2">@if ($loan->fine_paid_at) Lunas <x-date :value="$loan->fine_paid_at" /> @else Belum lunas @endif</td>
                            <td class="px-3 py-2 text-right"><x-rupiah :value="$loan->fine" /></td>
                        </tr>
                    @endforeach
                    <tr class="font-semibold text-slate-900">
                        <td colspan="5" class="px-3 py-2">Total</td>
                        <td class="px-3 py-2 text-right"><x-rupiah :value="$fineTotal" /></td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif

    <p class="mt-8 hidden text-sm text-slate-600 print:block">Dicetak {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name }}</p>
</x-admin-layout>
