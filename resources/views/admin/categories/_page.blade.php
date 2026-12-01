<x-admin-layout :title="$category ? 'Ubah kategori' : 'Tambah kategori'">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Kategori' => route('admin.categories.index'), ($category ? 'Ubah' : 'Tambah') => null]" />
    <x-page-header :title="$category ? 'Ubah kategori' : 'Tambah kategori'" />

    <form method="POST" x-data="{ loading: false }" @submit="loading = true"
          action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
        @csrf
        @if ($category) @method('PUT') @endif

        <x-input-label for="name" value="Nama kategori" />
        <x-text-input id="name" name="name" type="text" :value="old('name', $category?->name)" required autofocus placeholder="Contoh: Sains" />
        <x-input-error :messages="$errors->get('name')" />

        <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
            <a href="{{ route('admin.categories.index') }}" class="rounded-lg px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">Batal</a>
            <x-submit-button>Simpan kategori</x-submit-button>
        </div>
    </form>
</x-admin-layout>
