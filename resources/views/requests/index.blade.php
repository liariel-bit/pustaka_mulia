<x-app-layout title="Request buku - Pustaka Mulia">
    <div class="mx-auto max-w-2xl space-y-6 px-4 py-10">
        <form method="POST" action="{{ route('requests.store') }}" class="space-y-4 rounded-2xl border bg-white p-6" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <h1 class="font-display text-2xl text-slate-900">Request buku</h1>
            <div>
                <x-input-label for="title" value="Judul buku" />
                <x-text-input id="title" name="title" :value="old('title')" required maxlength="255" />
                <x-input-error :messages="$errors->get('title')" />
            </div>
            <div>
                <x-input-label for="author" value="Penulis (opsional)" />
                <x-text-input id="author" name="author" :value="old('author')" maxlength="255" />
            </div>
            <div>
                <x-input-label for="reason" value="Alasan (opsional)" />
                <textarea id="reason" name="reason" rows="3" maxlength="500" class="block w-full rounded-lg border-slate-300">{{ old('reason') }}</textarea>
            </div>
            <x-submit-button>Kirim request</x-submit-button>
        </form>

        <section class="rounded-2xl border bg-white p-6">
            <h2 class="font-display text-xl text-slate-900">Request kamu</h2>
            @forelse ($requests as $item)
                <div class="flex items-center justify-between gap-3 border-t border-slate-200 py-3">
                    <p>{{ $item->title }} <span class="text-sm text-slate-500">{{ $item->author }}</span></p>
                    <x-badge :color="['disetujui' => 'green', 'ditolak' => 'red'][$item->status] ?? 'amber'">{{ ucfirst($item->status) }}</x-badge>
                </div>
            @empty
                <p class="mt-2 text-sm text-slate-500">Belum ada request.</p>
            @endforelse
        </section>
    </div>
</x-app-layout>
