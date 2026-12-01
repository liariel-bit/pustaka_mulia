<x-admin-layout title="Kategori">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Kategori' => null]" />
    <x-page-header title="Kategori buku" subtitle="Kelompokkan buku agar mudah dicari.">
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">
            <x-icon name="plus" class="h-4 w-4" /> Tambah kategori
        </a>
    </x-page-header>

    @if ($categories->isEmpty())
        <x-empty-state icon="tag" title="Belum ada kategori" text="Buat kategori pertama, lalu tambahkan buku ke dalamnya.">
            <a href="{{ route('admin.categories.create') }}" class="text-sm font-medium text-teal-700 hover:underline">Tambah kategori</a>
        </x-empty-state>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nama kategori</th>
                        <th class="px-4 py-3 font-medium">Jumlah buku</th>
                        <th class="px-4 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($categories as $category)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $category->name }}</td>
                            <td class="px-4 py-3"><x-badge>{{ $category->books_count }} buku</x-badge></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}" title="Ubah" aria-label="Ubah {{ $category->name }}"
                                       class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-teal-700"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <button type="button" title="Hapus" aria-label="Hapus {{ $category->name }}"
                                            @click="$dispatch('confirm-delete', { action: @js(route('admin.categories.destroy', $category)), name: @js($category->name) })"
                                            class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $categories->links('vendor.pagination.pustaka') }}</div>
    @endif
</x-admin-layout>
