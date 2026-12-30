<x-app-layout title="Upcoming Titles - Pustaka Mulia">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="['Beranda' => route('home'), 'Upcoming Titles' => null]" />
        <x-page-header title="Upcoming Titles" subtitle="Buku yang akan segera masuk ke koleksi perpustakaan." />

        @if ($titles->isEmpty())
            <x-empty-state icon="book" title="Belum ada buku yang akan datang" text="Punya judul yang kamu inginkan? Kirim lewat Request buku.">
                <a href="{{ route('requests.index') }}" class="text-sm font-medium text-teal-700 hover:underline">Request buku</a>
            </x-empty-state>
        @else
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($titles as $item)
                    <x-upcoming-card :item="$item">
                        @if ($item->description)
                            <p class="mt-3 line-clamp-4 text-sm text-slate-600">{{ $item->description }}</p>
                        @endif
                        <div class="mt-auto pt-4">
                            @if ($item->peminat_count > 0)
                                <p class="mb-2 text-xs text-slate-500">{{ $item->peminat_count }} anggota menunggu</p>
                            @endif
                            @guest
                                <a href="{{ route('login') }}" class="block border border-slate-300 px-3 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Masuk untuk diingatkan</a>
                            @elseif (! auth()->user()->isAdmin())
                                @php $aktif = in_array($item->id, $diingatkan); @endphp
                                <form method="POST" action="{{ route('upcoming.remind', $item) }}">
                                    @csrf
                                    <button aria-label="{{ $aktif ? 'Matikan pengingat' : 'Ingatkan saya' }} untuk {{ $item->title }}"
                                            class="w-full px-3 py-2 text-sm font-semibold {{ $aktif ? 'border border-slate-300 text-slate-700 hover:bg-slate-50' : 'bg-teal-700 text-white hover:bg-teal-800' }}">
                                        {{ $aktif ? 'Matikan pengingat' : 'Ingatkan saya' }}
                                    </button>
                                </form>
                            @endguest
                        </div>
                    </x-upcoming-card>
                @endforeach
            </div>
            <div class="mt-8">{{ $titles->links('vendor.pagination.pustaka') }}</div>
        @endif
    </div>
</x-app-layout>
