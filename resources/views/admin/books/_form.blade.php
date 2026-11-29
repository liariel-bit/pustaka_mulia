<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <x-input-label for="title" value="Judul" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                      :value="old('title', $book->title ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="author" value="Penulis" />
        <x-text-input id="author" name="author" type="text" class="mt-1 block w-full"
                      :value="old('author', $book->author ?? '')" required />
        <x-input-error :messages="$errors->get('author')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="category_id" value="Kategori" />
        <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <option value="">-- Pilih kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $book->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="publisher" value="Penerbit" />
        <x-text-input id="publisher" name="publisher" type="text" class="mt-1 block w-full"
                      :value="old('publisher', $book->publisher ?? '')" />
        <x-input-error :messages="$errors->get('publisher')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="year" value="Tahun Terbit" />
        <x-text-input id="year" name="year" type="number" class="mt-1 block w-full"
                      :value="old('year', $book->year ?? '')" />
        <x-input-error :messages="$errors->get('year')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="isbn" value="ISBN" />
        <x-text-input id="isbn" name="isbn" type="text" class="mt-1 block w-full"
                      :value="old('isbn', $book->isbn ?? '')" />
        <x-input-error :messages="$errors->get('isbn')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="stock" value="Stok" />
        <x-text-input id="stock" name="stock" type="number" min="0" class="mt-1 block w-full"
                      :value="old('stock', $book->stock ?? 0)" required />
        <x-input-error :messages="$errors->get('stock')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="description" value="Deskripsi" />
        <textarea id="description" name="description" rows="4"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $book->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('admin.books.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
</div>