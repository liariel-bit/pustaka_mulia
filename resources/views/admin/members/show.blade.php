<x-admin-layout :title="$member->name">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Anggota' => route('admin.members.index'), $member->name => null]" />
    <x-page-header title="Detail anggota">
        <a href="{{ route('admin.members.edit', $member) }}" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Ubah data</a>
        <x-confirm-form
            :action="route('admin.members.reset-password', $member)"
            method="PATCH"
            title="Reset password anggota?"
            :message="$member->name.' akan keluar dari semua perangkat dan masuk lagi dengan password sementara. Pastikan orangnya benar, misalnya dengan melihat KTM.'"
            confirm-text="Ya, reset"
            class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Reset password
        </x-confirm-form>
        <x-confirm-form
            :action="route('admin.members.toggle', $member)"
            method="PATCH"
            :variant="$member->is_active ? 'danger' : 'primary'"
            :title="$member->is_active ? 'Nonaktifkan akun?' : 'Aktifkan akun?'"
            :message="$member->is_active ? $member->name.' tidak akan bisa masuk sampai akunnya diaktifkan lagi. Data peminjamannya tetap ada.' : $member->name.' akan bisa masuk dan meminjam lagi.'"
            :confirm-text="$member->is_active ? 'Ya, nonaktifkan' : 'Ya, aktifkan'"
            class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
            {{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
        </x-confirm-form>
    </x-page-header>

    @if (session('password_sementara'))
        <div class="mb-5 border-2 border-amber-500 bg-amber-50 p-4 text-sm text-amber-900" role="status">
            <p>Password sementara untuk {{ $member->name }}:</p>
            <p class="my-2 select-all font-mono text-xl font-semibold tracking-wider">{{ session('password_sementara') }}</p>
            <p>Catat sekarang, password ini tidak akan ditampilkan lagi. {{ $member->name }} wajib menggantinya setelah masuk.</p>
        </div>
    @endif

    <section class="flex flex-wrap items-start gap-5 rounded-xl border border-slate-200 bg-white p-5">
        <x-avatar :user="$member" class="h-16 w-16" />
        <div class="min-w-0 flex-1">
            <p class="text-lg font-semibold text-slate-900">{{ $member->name }}
                <x-badge :color="$member->is_active ? 'green' : 'red'">{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
            </p>
            <dl class="mt-3 grid gap-x-6 gap-y-2 text-sm sm:grid-cols-[7rem_1fr]">
                <dt class="text-slate-500">Email</dt><dd class="break-words text-slate-800">{{ $member->email }}</dd>
                <dt class="text-slate-500">NIM</dt><dd class="text-slate-800">{{ $member->nim ?? '-' }}</dd>
                <dt class="text-slate-500">Program studi</dt><dd class="text-slate-800">{{ $member->prodi ?? '-' }}</dd>
                <dt class="text-slate-500">Nomor HP</dt><dd class="text-slate-800">{{ $member->phone ?? '-' }}</dd>
                <dt class="text-slate-500">Alamat</dt><dd class="text-slate-800">{{ $member->address ?? '-' }}</dd>
                <dt class="text-slate-500">Terdaftar</dt><dd class="text-slate-800"><x-date :value="$member->created_at" /></dd>
            </dl>
        </div>
    </section>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Sedang dipinjam" :value="$active" icon="book" tone="amber" />
        <x-stat-card label="Total peminjaman" :value="$total" icon="clock" tone="teal" />
        <x-stat-card label="Denda belum lunas" :value="'Rp'.number_format($unpaid, 0, ',', '.')" icon="alert" tone="rose" />
    </div>

    <h2 class="mb-3 mt-8 font-semibold text-slate-900">Riwayat peminjaman</h2>
    @if ($loans->isEmpty())
        <x-empty-state icon="clock" title="Belum ada peminjaman" />
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs">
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
                        @php $sudahDisetujui = $loan->sudahTerjadi(); @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $loan->book->title }}</td>
                            <td class="px-4 py-3 text-slate-600"><x-date :value="$sudahDisetujui ? $loan->loan_date : null" /></td>
                            <td class="px-4 py-3 text-slate-600"><x-date :value="$sudahDisetujui ? $loan->due_date : null" /></td>
                            <td class="px-4 py-3"><x-loan-status :loan="$loan" /></td>
                            <td class="px-4 py-3 text-right text-slate-600"><x-loan-fine :loan="$loan" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $loans->links('vendor.pagination.pustaka') }}</div>
    @endif
</x-admin-layout>
