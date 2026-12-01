<x-app-layout title="Dashboard - Pustaka">
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <x-page-header :title="'Halo, '.auth()->user()->name" subtitle="Ringkasan peminjamanmu.">
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">
                <x-icon name="search" class="h-4 w-4" /> Cari buku
            </a>
        </x-page-header>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-card label="Sedang dipinjam" :value="$active" icon="book" tone="amber" />
            <x-stat-card label="Total peminjaman" :value="$total" icon="clock" tone="teal" />
            <x-stat-card label="Total denda" :value="'Rp'.number_format($fines, 0, ',', '.')" icon="alert" tone="rose" />
        </div>

        <h2 class="font-display mb-4 mt-10 text-xl font-semibold text-slate-900">Riwayat peminjaman</h2>
        @if ($loans->isEmpty())
            <x-empty-state icon="book" title="Belum ada peminjaman" text="Pilih buku dari katalog, lalu pinjam. Riwayatnya akan muncul di sini.">
                <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-teal-700 hover:underline">Buka katalog</a>
            </x-empty-state>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-medium">Buku</th>
                            <th class="px-4 py-3 font-medium">Tanggal pinjam</th>
                            <th class="px-4 py-3 font-medium">Jatuh tempo</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 text-right font-medium">Denda</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($loans as $loan)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $loan->book->title }}</td>
                                <td class="px-4 py-3 text-slate-600"><x-date :value="$loan->loan_date" /></td>
                                <td class="px-4 py-3 text-slate-600"><x-date :value="$loan->due_date" /></td>
                                <td class="px-4 py-3"><x-loan-status :loan="$loan" /></td>
                                <td class="px-4 py-3 text-right text-slate-600">{{ $loan->fine > 0 ? 'Rp'.number_format($loan->fine, 0, ',', '.') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
