<x-app-layout title="Form peminjaman - Pustaka Mulia">
    <div class="mx-auto max-w-xl px-4 py-10 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
            <h1 class="font-display text-2xl font-semibold text-slate-900">Form peminjaman</h1>
            <p class="mt-1 text-sm text-slate-600">{{ $book->title }} oleh {{ $book->author }}</p>

            <form method="POST" action="{{ route('loans.store', $book) }}" enctype="multipart/form-data" class="mt-6 space-y-4"
                  x-data="{ loading: false, preview: null }" @submit="loading = true">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" :value="$user->name" disabled />
                </div>

                <div>
                    <x-input-label for="nim" value="NIM" />
                    <x-text-input id="nim" name="nim" :value="old('nim', $user->nim)" maxlength="20" required />
                    <x-input-error :messages="$errors->get('nim')" />
                </div>

                <div>
                    <x-input-label for="prodi" value="Program studi" />
                    <x-text-input id="prodi" name="prodi" :value="old('prodi', $user->prodi)" maxlength="100" required />
                    <x-input-error :messages="$errors->get('prodi')" />
                </div>

                <div>
                    <x-input-label for="phone" value="Nomor HP" />
                    <x-text-input id="phone" name="phone" type="tel" :value="old('phone', $user->phone)" maxlength="20" required />
                    <x-input-error :messages="$errors->get('phone')" />
                </div>

                <div>
                    <x-input-label for="ktm_photo" value="Foto KTM (JPG/PNG, maksimal 2 MB)" />
                    <input id="ktm_photo" name="ktm_photo" type="file" accept="image/jpeg,image/png" required class="block w-full text-sm"
                           @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                    <x-input-error :messages="$errors->get('ktm_photo')" />
                    <img x-show="preview" x-cloak :src="preview" alt="Pratinjau KTM" class="mt-3 max-h-48 rounded-lg border border-slate-200">
                </div>

                <p class="text-sm text-slate-500">Masa pinjam {{ config('perpustakaan.masa_pinjam') }} hari, dihitung sejak buku kamu ambil. Denda telat <x-rupiah :value="config('perpustakaan.denda_per_hari')" /> per hari sampai buku diterima petugas.</p>

                <p class="text-sm text-slate-500">Foto KTM hanya bisa dilihat petugas, dan dihapus otomatis setelah peminjamanmu selesai.</p>

                <div class="flex items-center gap-3">
                    <x-submit-button>Ajukan peminjaman</x-submit-button>
                    <a href="{{ route('catalog.show', $book) }}" class="text-sm font-medium text-slate-700 hover:underline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
