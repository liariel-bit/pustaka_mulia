<x-admin-layout title="Dashboard">
    <x-page-header title="Dashboard" subtitle="Gambaran singkat aktivitas perpustakaan." />

    @if ($akunLemah->isNotEmpty())
        <div class="mb-6 border-2 border-rose-600 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
            <p class="font-semibold">Password akun contoh belum diganti</p>
            <p class="mt-1">{{ $akunLemah->pluck('email')->join(', ', ' dan ') }} masih memakai password bawaan yang mudah ditebak. Ganti atau nonaktifkan sebelum web ini online.</p>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total buku" :value="$stats['books']" icon="book" tone="teal" />
        <x-stat-card label="Anggota" :value="$stats['members']" icon="users" tone="slate" />
        <x-stat-card label="Sedang dipinjam" :value="$stats['active']" icon="clock" tone="amber" />
        <x-stat-card label="Terlambat" :value="$stats['overdue']" icon="alert" tone="rose" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-5">
        <section class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-3">
            <h2 class="font-semibold text-slate-900">Peminjaman 6 bulan terakhir</h2>
            <div class="mt-6 flex h-44 items-end gap-3" role="img" aria-label="Grafik batang jumlah peminjaman per bulan">
                @foreach ($chart as $c)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-xs font-medium text-slate-600">{{ $c['value'] }}</span>
                        <div class="w-full rounded-t-md bg-teal-600" style="height: {{ max(4, round($c['value'] / $chartMax * 100)) }}%"></div>
                        <span class="text-xs text-slate-500">{{ $c['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-2">
            <h2 class="font-semibold text-slate-900">Buku per kategori</h2>
            @php $maxBooks = max(1, $byCategory->max('books_count')); @endphp
            <ul class="mt-5 space-y-4">
                @forelse ($byCategory as $category)
                    <li>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-700">{{ $category->name }}</span>
                            <span class="font-medium text-slate-900">{{ $category->books_count }}</span>
                        </div>
                        <div class="mt-1.5 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-amber-500" style="width: {{ round($category->books_count / $maxBooks * 100) }}%"></div>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Belum ada kategori.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="mt-6">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Aktivitas terbaru</h2>
            <a href="{{ route('admin.loans.index') }}" class="text-sm font-medium text-teal-700 hover:underline">Lihat semua</a>
        </div>
        @if ($recent->isEmpty())
            <x-empty-state icon="clock" title="Belum ada aktivitas" text="Peminjaman terbaru akan muncul di sini." />
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-medium">Anggota</th>
                            <th class="px-4 py-3 font-medium">Buku</th>
                            <th class="px-4 py-3 font-medium">Tanggal pinjam</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recent as $loan)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $loan->user->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $loan->book->title }}</td>
                                <td class="px-4 py-3 text-slate-600"><x-date :value="$loan->loan_date" /></td>
                                <td class="px-4 py-3"><x-loan-status :loan="$loan" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-admin-layout>
