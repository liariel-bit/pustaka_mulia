<x-admin-layout title="Upcoming Titles">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Upcoming Titles' => null]" />
    <x-page-header title="Upcoming Titles" subtitle="Buku yang akan datang. Setelah tiba, pindahkan ke katalog.">
        <a href="{{ route('admin.upcoming.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">
            <x-icon name="plus" class="h-4 w-4" /> Tambah
        </a>
    </x-page-header>

    <x-input-error :messages="$errors->get('stock')" class="mb-4" />

    @if ($titles->isEmpty())
        <x-empty-state icon="book" title="Belum ada upcoming title" text="Tambahkan buku yang sudah dipesan tapi belum tiba." />
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs">
                    <tr>
                        <th class="px-4 py-3 font-medium">Buku</th>
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <th class="px-4 py-3 font-medium">Kedatangan</th>
                        <th class="px-4 py-3 font-medium">Peminat</th>
                        <th class="px-4 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($titles as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <x-book-cover :book="$item" :compact="true" class="w-9" />
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $item->title }}</p>
                                        <p class="text-slate-500">{{ $item->author }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3"><x-badge color="teal">{{ $item->category->name }}</x-badge></td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->perkiraan() }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->peminat_count }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <x-confirm-form
                                        :action="route('admin.upcoming.publish', $item)"
                                        title="Buku sudah datang?"
                                        :message="$item->title.' akan masuk katalog dan hilang dari Upcoming Titles. '.$item->peminat_count.' anggota akan diberi tahu.'"
                                        confirm-text="Masukkan ke katalog"
                                        class="whitespace-nowrap bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-800">
                                        Sudah datang
                                        <x-slot:fields>
                                            <x-input-label for="stok-{{ $item->id }}" value="Jumlah stok" />
                                            <x-text-input id="stok-{{ $item->id }}" name="stock" type="number" min="1" max="1000" value="1" required />
                                        </x-slot:fields>
                                    </x-confirm-form>
                                    <a href="{{ route('admin.upcoming.edit', $item) }}" title="Ubah" aria-label="Ubah {{ $item->title }}"
                                       class="p-2 text-slate-500 hover:bg-slate-100 hover:text-teal-700"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <button type="button" title="Hapus" aria-label="Hapus {{ $item->title }}"
                                            @click="$dispatch('confirm-delete', { action: @js(route('admin.upcoming.destroy', $item)), name: @js($item->title) })"
                                            class="p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $titles->links('vendor.pagination.pustaka') }}</div>
    @endif
</x-admin-layout>
