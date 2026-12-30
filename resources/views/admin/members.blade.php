<x-admin-layout title="Anggota">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Anggota' => null]" />
    <x-page-header title="Anggota" subtitle="Daftar anggota yang sudah mendaftar." />

    <div class="mb-4"><x-search-form placeholder="Cari nama, email, atau NIM" /></div>

    @if ($members->isEmpty())
        <x-empty-state icon="users" title="Anggota tidak ditemukan" text="Belum ada anggota yang cocok dengan pencarianmu." />
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs text-slate-500">
                    <tr>
                        <x-sortable field="name" label="Anggota" />
                        <th class="px-4 py-3 font-medium">Telepon</th>
                        <x-sortable field="loans_count" label="Total pinjam" />
                        <th class="px-4 py-3 font-medium">Sedang dipinjam</th>
                        <x-sortable field="created_at" label="Terdaftar" />
                        <th class="px-4 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($members as $member)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <x-avatar :user="$member" class="h-9 w-9" />
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $member->name }} @unless ($member->is_active) <x-badge color="red">Nonaktif</x-badge> @endunless</p>
                                        <p class="text-slate-500">{{ $member->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $member->phone ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $member->loans_count }}</td>
                            <td class="px-4 py-3">
                                @if ($member->active_loans_count > 0)
                                    <x-badge color="amber">{{ $member->active_loans_count }} buku</x-badge>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600"><x-date :value="$member->created_at" /></td>
                            <td class="px-4 py-3 text-right"><a href="{{ route('admin.members.show', $member) }}" class="font-medium text-teal-700 hover:underline">Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $members->links('vendor.pagination.pustaka') }}</div>
    @endif
</x-admin-layout>
