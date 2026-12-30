<x-app-layout title="Notifikasi - Pustaka Mulia">
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <x-page-header title="Notifikasi" :subtitle="auth()->user()->isAdmin() ? 'Pengajuan pinjam, pengembalian, dan request buku dari anggota.' : 'Hasil pengajuan, pengingat jatuh tempo, dan giliran antrean.'">
            @if (auth()->user()->unreadNotifications()->exists())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf @method('PATCH')
                    <button class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Tandai semua dibaca</button>
                </form>
            @endif
        </x-page-header>

        @if ($notifications->isEmpty())
            <x-empty-state icon="bell" title="Belum ada notifikasi" text="Kabar terbaru akan muncul di sini." />
        @else
            <div class="divide-y divide-slate-200 rounded-xl border border-slate-200 bg-white">
                @foreach ($notifications as $item)
                    <a href="{{ route('notifications.open', $item->id) }}" class="block px-5 py-4 hover:bg-slate-50 {{ $item->read_at ? '' : 'bg-teal-50' }}">
                        <div class="flex items-start justify-between gap-4">
                            <p class="font-semibold text-slate-900">{{ $item->data['judul'] }}</p>
                            @unless ($item->read_at) <x-badge color="teal">Baru</x-badge> @endunless
                        </div>
                        <p class="mt-1 text-sm text-slate-700">{{ $item->data['pesan'] }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $item->created_at->diffForHumans() }}</p>
                    </a>
                @endforeach
            </div>
            <div class="mt-6">{{ $notifications->links('vendor.pagination.pustaka') }}</div>
        @endif
    </div>
</x-app-layout>
