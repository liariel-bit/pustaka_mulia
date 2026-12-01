<x-admin-layout title="Peminjaman">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Peminjaman' => null]" />
    <x-page-header title="Peminjaman" subtitle="Pantau siapa meminjam buku apa, dan kapan harus kembali." />

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-1 rounded-lg bg-slate-100 p-1 text-sm">
            @foreach ([null => 'Semua', 'dipinjam' => 'Dipinjam', 'terlambat' => 'Terlambat', 'dikembalikan' => 'Dikembalikan'] as $key => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $key, 'page' => null]) }}"
                   class="rounded-md px-3 py-1.5 font-medium {{ (string) $status === (string) $key ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">{{ $label }}</a>
            @endforeach
        </div>
        <x-search-form placeholder="Cari anggota atau buku" />
    </div>

    @if ($loans->isEmpty())
        <x-empty-state icon="clock" title="Belum ada data peminjaman" text="Data akan muncul di sini setelah anggota meminjam buku." />
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Anggota</th>
                        <th class="px-4 py-3 font-medium">Buku</th>
                        <th class="px-4 py-3 font-medium">Tanggal pinjam</th>
                        <th class="px-4 py-3 font-medium">Jatuh tempo</th>
                        <th class="px-4 py-3 font-medium">Dikembalikan</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 text-right font-medium">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($loans as $loan)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $loan->user->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $loan->book->title }}</td>
                            <td class="px-4 py-3 text-slate-600"><x-date :value="$loan->loan_date" /></td>
                            <td class="px-4 py-3 text-slate-600"><x-date :value="$loan->due_date" /></td>
                            <td class="px-4 py-3 text-slate-600"><x-date :value="$loan->return_date" /></td>
                            <td class="px-4 py-3"><x-loan-status :loan="$loan" /></td>
                            <td class="px-4 py-3 text-right text-slate-600">{{ $loan->fine > 0 ? 'Rp'.number_format($loan->fine, 0, ',', '.') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $loans->links('vendor.pagination.pustaka') }}</div>
    @endif
</x-admin-layout>
