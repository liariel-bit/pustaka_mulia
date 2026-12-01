<x-admin-layout title="Kelola buku">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Buku' => null]" />
    <x-page-header title="Kelola buku" subtitle="Tambah, ubah, dan atur stok buku perpustakaan.">
        <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">
            <x-icon name="plus" class="h-4 w-4" /> Tambah buku
        </a>
    </x-page-header>

    <div class="mb-4"><x-search-form placeholder="Cari judul atau penulis" /></div>

    @if ($books->isEmpty())
        <x-empty-state icon="book" title="Buku tidak ditemukan" text="Belum ada buku yang cocok. Tambahkan buku baru atau ubah kata kunci pencarian." />
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs text-slate-500">
                    <tr>
                        <x-sortable field="title" label="Buku" />
                        <x-sortable field="author" label="Penulis" />
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <x-sortable field="year" label="Tahun" />
                        <x-sortable field="stock" label="Stok" />
                        <th class="px-4 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($books as $book)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <x-book-cover :book="$book" :compact="true" class="w-9" />
                                    <span class="font-medium text-slate-900">{{ $book->title }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $book->author }}</td>
                            <td class="px-4 py-3"><x-badge color="teal">{{ $book->category->name }}</x-badge></td>
                            <td class="px-4 py-3 text-slate-600">{{ $book->year ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($book->stock > 0)
                                    <x-badge color="green">{{ $book->stock }}</x-badge>
                                @else
                                    <x-badge color="red">Habis</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.books.edit', $book) }}" title="Ubah" aria-label="Ubah {{ $book->title }}"
                                       class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-teal-700"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <button type="button" title="Hapus" aria-label="Hapus {{ $book->title }}"
                                            @click="$dispatch('confirm-delete', { action: @js(route('admin.books.destroy', $book)), name: @js($book->title) })"
                                            class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $books->links('vendor.pagination.pustaka') }}</div>
    @endif
</x-admin-layout>
