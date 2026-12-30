<x-app-layout title="Dashboard - Pustaka Mulia">
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <x-page-header :title="'Halo, '.auth()->user()->name" subtitle="Ringkasan peminjamanmu.">
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">
                <x-icon name="search" class="h-4 w-4" /> Cari buku
            </a>
        </x-page-header>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-card label="Sedang dipinjam" :value="$active" icon="book" tone="amber" />
            <x-stat-card label="Total peminjaman" :value="$total" icon="clock" tone="teal" />
            <x-stat-card label="Denda belum lunas" :value="'Rp'.number_format($unpaid, 0, ',', '.')" icon="alert" tone="rose" />
        </div>

        @if ($unpaid > 0)
            <p class="mt-4 border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">Bayar dendamu ke petugas perpustakaan. Kamu belum bisa meminjam buku lagi sampai dendanya lunas.</p>
        @endif

        @if ($queues->isNotEmpty())
            <h2 class="font-display mb-4 mt-10 text-xl font-semibold text-slate-900">Antrean kamu</h2>
            <div class="divide-y divide-slate-200 rounded-xl border border-slate-200 bg-white">
                @foreach ($queues as $antrean)
                    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-sm">
                        <div>
                            <a href="{{ route('catalog.show', $antrean->book) }}" class="font-medium text-slate-900 hover:underline">{{ $antrean->book->title }}</a>
                            @if ($antrean->giliranTiba())
                                <p class="text-teal-800">Giliranmu! Ajukan sebelum {{ $antrean->expires_at->translatedFormat('d M Y H:i') }}.</p>
                            @else
                                <p class="text-slate-500">Antrean nomor {{ $antrean->posisi() }}</p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('queues.destroy', $antrean->book) }}">
                            @csrf @method('DELETE')
                            <button class="border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Keluar antrean</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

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
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($loans as $loan)
                            @php $sudahDisetujui = $loan->sudahTerjadi(); @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $loan->book->title }}</td>
                                <td class="px-4 py-3 text-slate-600">
                                    @if ($sudahDisetujui) <x-date :value="$loan->loan_date" /> @else - @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    @if ($sudahDisetujui) <x-date :value="$loan->due_date" /> @else - @endif
                                </td>
                                <td class="px-4 py-3"><x-loan-status :loan="$loan" />
                                    @if ($loan->reject_reason) <p class="mt-1 max-w-48 text-xs text-slate-500">{{ $loan->reject_reason }}</p> @endif
                                    @if ($loan->status === 'siap_diambil') <p class="mt-1 text-xs text-slate-600">Ambil paling lambat <x-date :value="$loan->pickup_deadline" /></p> @endif
                                </td>
                                <td class="px-4 py-3 text-right text-slate-600">
                                    <x-loan-fine :loan="$loan" />
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($loan->status === 'dipinjam' && ! $loan->return_requested_at)
                                        <div class="flex justify-end gap-2">
                                        @unless ($loan->alasanTidakBisaPerpanjang())
                                            <x-confirm-form
                                                :action="route('loans.extend', $loan)"
                                                method="PATCH"
                                                title="Perpanjang masa pinjam?"
                                                :message="$loan->book->title.' diperpanjang '.config('perpustakaan.lama_perpanjang').' hari. Perpanjangan hanya bisa '.config('perpustakaan.maks_perpanjang').' kali.'"
                                                confirm-text="Ya, perpanjang"
                                                class="border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Perpanjang
                                            </x-confirm-form>
                                        @endunless
                                        <x-confirm-form
                                            :action="route('loans.return', $loan)"
                                            method="PATCH"
                                            title="Kembalikan buku ini?"
                                            :message="'Pengembalian '.$loan->book->title.' akan diajukan ke admin. Serahkan bukunya ke petugas, karena denda dihitung sampai buku diterima.'"
                                            confirm-text="Ya, ajukan"
                                            class="rounded-lg bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-800">
                                            Kembalikan
                                        </x-confirm-form>
                                        </div>
                                    @elseif (in_array($loan->status, ['diajukan', 'siap_diambil']))
                                        <x-confirm-form
                                            :action="route('loans.cancel', $loan)"
                                            method="PATCH"
                                            variant="danger"
                                            title="Batalkan peminjaman?"
                                            :message="'Peminjaman '.$loan->book->title.' akan dibatalkan.'"
                                            confirm-text="Ya, batalkan"
                                            class="border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Batalkan
                                        </x-confirm-form>
                                    @elseif ($loan->status === 'dipinjam')
                                        <span class="text-xs text-slate-500">Menunggu admin</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
