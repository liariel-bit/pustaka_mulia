@php $judul = $item ? 'Ubah upcoming title' : 'Tambah upcoming title'; @endphp
<x-admin-layout :title="$judul">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Upcoming Titles' => route('admin.upcoming.index'), ($item ? 'Ubah' : 'Tambah') => null]" />
    <x-page-header :title="$judul" />

    <form method="POST" enctype="multipart/form-data" x-data="{ loading: false }" @submit="loading = true"
          action="{{ $item ? route('admin.upcoming.update', $item) : route('admin.upcoming.store') }}"
          class="max-w-2xl space-y-5 rounded-xl border border-slate-200 bg-white p-6">
        @csrf
        @if ($item) @method('PUT') @endif

        <div>
            <x-input-label for="title" value="Judul" />
            <x-text-input id="title" name="title" :value="old('title', $item?->title)" required maxlength="255" />
            <x-input-error :messages="$errors->get('title')" />
        </div>
        <div>
            <x-input-label for="author" value="Penulis" />
            <x-text-input id="author" name="author" :value="old('author', $item?->author)" required maxlength="255" />
            <x-input-error :messages="$errors->get('author')" />
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="category_id" value="Kategori" />
                <x-select id="category_id" name="category_id" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $item?->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </x-select>
                <x-input-error :messages="$errors->get('category_id')" />
            </div>
            <div>
                <x-input-label for="expected_date" value="Perkiraan tanggal (opsional)" />
                <x-text-input id="expected_date" name="expected_date" type="date" :value="old('expected_date', $item?->expected_date?->format('Y-m-d'))" />
                <x-input-error :messages="$errors->get('expected_date')" />
            </div>
        </div>
        <div>
            <x-input-label for="description" value="Deskripsi (opsional)" />
            <textarea id="description" name="description" rows="4" maxlength="2000" class="block w-full text-sm">{{ old('description', $item?->description) }}</textarea>
            <x-input-error :messages="$errors->get('description')" />
        </div>
        <div>
            <x-input-label for="cover" value="Sampul (opsional, JPG/PNG/WEBP, maksimal 2 MB)" />
            @if ($item?->cover)
                <img src="{{ asset('storage/'.$item->cover) }}" alt="Sampul saat ini" class="mb-3 w-24">
            @endif
            <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm">
            <x-input-error :messages="$errors->get('cover')" />
        </div>
        <div class="flex items-center gap-3">
            <x-submit-button>Simpan</x-submit-button>
            <a href="{{ route('admin.upcoming.index') }}" class="text-sm font-medium text-slate-700 hover:underline">Batal</a>
        </div>
    </form>
</x-admin-layout>
