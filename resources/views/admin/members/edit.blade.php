<x-admin-layout title="Ubah anggota">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Anggota' => route('admin.members.index'), $member->name => route('admin.members.show', $member), 'Ubah' => null]" />
    <x-page-header title="Ubah data anggota" />

    <form method="POST" action="{{ route('admin.members.update', $member) }}" class="max-w-xl space-y-5 rounded-xl border border-slate-200 bg-white p-6"
          x-data="{ loading: false }" @submit="loading = true">
        @csrf @method('PUT')
        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" name="name" :value="old('name', $member->name)" required maxlength="255" />
            <x-input-error :messages="$errors->get('name')" />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $member->email)" required maxlength="255" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <x-input-label for="nim" value="NIM" />
            <x-text-input id="nim" name="nim" :value="old('nim', $member->nim)" maxlength="20" />
            <x-input-error :messages="$errors->get('nim')" />
        </div>
        <div>
            <x-input-label for="prodi" value="Program studi" />
            <x-text-input id="prodi" name="prodi" :value="old('prodi', $member->prodi)" maxlength="100" />
            <x-input-error :messages="$errors->get('prodi')" />
        </div>
        <div>
            <x-input-label for="phone" value="Nomor HP" />
            <x-text-input id="phone" name="phone" type="tel" :value="old('phone', $member->phone)" maxlength="20" />
            <x-input-error :messages="$errors->get('phone')" />
        </div>
        <div>
            <x-input-label for="address" value="Alamat" />
            <x-text-input id="address" name="address" :value="old('address', $member->address)" maxlength="255" />
            <x-input-error :messages="$errors->get('address')" />
        </div>
        <div class="flex items-center gap-3">
            <x-submit-button>Simpan</x-submit-button>
            <a href="{{ route('admin.members.show', $member) }}" class="text-sm font-medium text-slate-700 hover:underline">Batal</a>
        </div>
    </form>
</x-admin-layout>
