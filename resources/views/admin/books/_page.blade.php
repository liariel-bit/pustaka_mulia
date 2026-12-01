<x-admin-layout :title="$book ? 'Ubah buku' : 'Tambah buku'">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Buku' => route('admin.books.index'), ($book ? 'Ubah' : 'Tambah') => null]" />
    <x-page-header :title="$book ? 'Ubah buku' : 'Tambah buku'" subtitle="Lengkapi data buku, lalu simpan." />

    <form method="POST" enctype="multipart/form-data" x-data="{ loading: false }" @submit="loading = true"
          action="{{ $book ? route('admin.books.update', $book) : route('admin.books.store') }}"
          class="rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
        @csrf
        @if ($book) @method('PUT') @endif

        <div class="grid gap-8 lg:grid-cols-3">
            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-2">
                <div class="sm:col-span-2">
                    <x-input-label for="title" value="Judul" />
                    <x-text-input id="title" name="title" type="text" :value="old('title', $book?->title)" required autofocus />
                    <x-input-error :messages="$errors->get('title')" />
                </div>
                <div>
                    <x-input-label for="author" value="Penulis" />
                    <x-text-input id="author" name="author" type="text" :value="old('author', $book?->author)" required />
                    <x-input-error :messages="$errors->get('author')" />
                </div>
                <div>
                    <x-input-label for="category_id" value="Kategori" />
                    <x-select id="category_id" name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $book?->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('category_id')" />
                </div>
                <div>
                    <x-input-label for="publisher" value="Penerbit" />
                    <x-text-input id="publisher" name="publisher" type="text" :value="old('publisher', $book?->publisher)" />
                    <x-input-error :messages="$errors->get('publisher')" />
                </div>
                <div>
                    <x-input-label for="year" value="Tahun terbit" />
                    <x-text-input id="year" name="year" type="number" :value="old('year', $book?->year)" />
                    <x-input-error :messages="$errors->get('year')" />
                </div>
                <div>
                    <x-input-label for="isbn" value="ISBN" />
                    <x-text-input id="isbn" name="isbn" type="text" :value="old('isbn', $book?->isbn)" />
                    <x-input-error :messages="$errors->get('isbn')" />
                </div>
                <div>
                    <x-input-label for="stock" value="Stok" />
                    <x-text-input id="stock" name="stock" type="number" min="0" :value="old('stock', $book?->stock ?? 0)" required />
                    <x-input-error :messages="$errors->get('stock')" />
                </div>
                <div class="sm:col-span-2">
                    <x-input-label for="description" value="Deskripsi" />
                    <textarea id="description" name="description" rows="5"
                              class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">{{ old('description', $book?->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>
            </div>

            <div x-data="{ preview: @js($book && $book->cover ? asset('storage/'.$book->cover) : null) }">
                <x-input-label for="cover" value="Sampul buku" />
                <div class="flex aspect-[3/4] w-40 items-center justify-center overflow-hidden rounded-lg border border-dashed border-slate-300 bg-slate-50">
                    <template x-if="preview"><img :src="preview" alt="Pratinjau sampul" class="h-full w-full object-cover"></template>
                    <span x-show="!preview" class="px-3 text-center text-xs text-slate-500">Belum ada sampul. Sampul otomatis dibuat dari judul.</span>
                </div>
                <input id="cover" type="file" name="cover" accept="image/*"
                       @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                       class="mt-3 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-teal-800 hover:file:bg-teal-100">
                <p class="mt-1.5 text-xs text-slate-500">JPG atau PNG, maksimal 2 MB.</p>
                <x-input-error :messages="$errors->get('cover')" />
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
            <a href="{{ route('admin.books.index') }}" class="rounded-lg px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">Batal</a>
            <x-submit-button>Simpan buku</x-submit-button>
        </div>
    </form>
</x-admin-layout>
