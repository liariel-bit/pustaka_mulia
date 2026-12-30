<x-app-layout :title="$book->title.' - Pustaka Mulia'">
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="['Katalog' => route('catalog.index'), $book->category->name => route('catalog.index', ['category' => $book->category_id]), \Illuminate\Support\Str::limit($book->title, 40) => null]" />

        <div class="grid gap-10 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 md:grid-cols-[14rem_1fr]">
            <x-book-cover :book="$book" class="mx-auto w-48 md:w-full" />

            <div>
                <x-badge color="teal">{{ $book->category->name }}</x-badge>
                <h1 class="font-display mt-3 text-3xl font-semibold leading-tight text-slate-900">{{ $book->title }}</h1>
                <p class="mt-1 text-lg text-slate-600">oleh {{ $book->author }}</p>

                <div class="mt-4">
                    @if ($book->stock > 0)
                        <x-badge color="green">Tersedia, sisa {{ $book->stock }} buku</x-badge>
                    @else
                        <x-badge color="red">Sedang dipinjam semua</x-badge>
                    @endif
                </div>

                <dl class="mt-6 grid grid-cols-[7rem_1fr] gap-y-2.5 border-t border-slate-100 pt-6 text-sm">
                    <dt class="text-slate-500">Penerbit</dt><dd class="text-slate-800">{{ $book->publisher ?? '-' }}</dd>
                    <dt class="text-slate-500">Tahun terbit</dt><dd class="text-slate-800">{{ $book->year ?? '-' }}</dd>
                    <dt class="text-slate-500">ISBN</dt><dd class="text-slate-800">{{ $book->isbn ?? '-' }}</dd>
                </dl>

                @if ($book->description)
                    <p class="mt-6 max-w-prose leading-relaxed text-slate-700">{{ $book->description }}</p>
                @endif

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        @if (in_array($pinjamanAktif?->status, ['diajukan', 'siap_diambil']))
                            <span class="bg-indigo-50 px-6 py-2.5 text-sm font-semibold text-indigo-700">
                                @if ($pinjamanAktif->status === 'diajukan') Menunggu persetujuan admin @else Siap diambil sampai <x-date :value="$pinjamanAktif->pickup_deadline" /> @endif
                            </span>
                            <x-confirm-form
                                :action="route('loans.cancel', $pinjamanAktif)"
                                method="PATCH"
                                variant="danger"
                                title="Batalkan peminjaman?"
                                message="Peminjaman buku ini akan dibatalkan."
                                confirm-text="Ya, batalkan"
                                class="border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                Batalkan
                            </x-confirm-form>
                        @elseif ($pinjamanAktif?->return_requested_at)
                            <button type="button" disabled class="cursor-not-allowed rounded-lg bg-sky-50 px-6 py-2.5 text-sm font-semibold text-sky-700">Menunggu konfirmasi pengembalian</button>
                        @elseif ($pinjamanAktif)
                            <x-confirm-form
                                :action="route('loans.return', $pinjamanAktif)"
                                method="PATCH"
                                title="Kembalikan buku ini?"
                                message="Pengembalian akan diajukan ke admin. Serahkan bukunya ke petugas, karena denda dihitung sampai buku diterima."
                                confirm-text="Ya, ajukan"
                                class="rounded-lg bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">
                                Kembalikan buku
                            </x-confirm-form>
                        @elseif (auth()->user()->isAdmin())
                            <a href="{{ route('admin.books.edit', $book) }}" class="rounded-lg bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Ubah buku ini</a>
                        @elseif ($bisaDipinjam && $alasanAkun)
                            <p class="w-full border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ $alasanAkun }}</p>
                        @elseif ($bisaDipinjam)
                            <a href="{{ route('loans.create', $book) }}" class="rounded-lg bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Pinjam buku ini</a>
                        @elseif ($antreanSaya)
                            <span class="bg-indigo-50 px-4 py-2.5 text-sm font-semibold text-indigo-700">Antrean nomor {{ $antreanSaya->posisi() }}</span>
                            <form method="POST" action="{{ route('queues.destroy', $book) }}">
                                @csrf @method('DELETE')
                                <button class="border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Keluar antrean</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('queues.store', $book) }}">
                                @csrf
                                <button class="rounded-lg bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Masuk antrean</button>
                            </form>
                            <span class="text-sm text-slate-500">{{ $book->stock > 0 ? 'Stok sedang ditahan untuk antrean.' : 'Stok habis.' }} {{ $jumlahAntrean }} orang mengantre.</span>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Masuk untuk meminjam</a>
                    @endauth
                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke katalog
                    </a>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-12">
                <h2 class="font-display text-xl font-semibold text-slate-900">Buku serupa</h2>
                <div class="mt-5 grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ($related as $item)
                        <x-book-card :book="$item" />
                    @endforeach
                </div>
            </section>
        @endif

        @php
            $reviews = $book->reviews()->with('user')->latest()->get();
            $ulasanSaya = $reviews->firstWhere('user_id', auth()->id());
            $pernahPinjam = auth()->check()
                && $book->loans()
                    ->where('user_id', auth()->id())
                    ->disetujui()
                    ->exists();
        @endphp

        <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
            <h2 class="text-xl font-semibold text-slate-900">Rating & Ulasan</h2>

            @if ($reviews->isNotEmpty())
                <p class="mt-1 text-slate-600">
                    ⭐ {{ number_format($reviews->avg('rating'), 1) }} dari 5 ({{ $reviews->count() }} ulasan)
                </p>
            @endif

            @if ($pernahPinjam)
                <form method="POST" action="{{ route('reviews.store', $book) }}" class="mt-6"
                      x-data="{ loading: false }" @submit="loading = true">
                    @csrf

                    <label for="rating" class="text-sm text-slate-800">Rating</label>
                    <select id="rating" name="rating" required class="mt-1 block rounded-lg border-slate-200">
                        <option value="">Pilih rating</option>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('rating', $ulasanSaya?->rating) == $i)>
                                {{ str_repeat('★', $i) }} ({{ $i }})
                            </option>
                        @endfor
                    </select>
                    @error('rating') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                    <label for="comment" class="mt-4 block text-sm text-slate-800">Ulasan (opsional)</label>
                    <textarea id="comment" name="comment" rows="3" maxlength="1000"
                              class="mb-3 mt-1 block w-full rounded-lg border-slate-200">{{ old('comment', $ulasanSaya?->comment) }}</textarea>
                    @error('comment') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                    <x-submit-button>{{ $ulasanSaya ? 'Perbarui ulasan' : 'Kirim ulasan' }}</x-submit-button>
                </form>
            @else
                <p class="mt-4 text-sm text-slate-500">Hanya anggota yang pernah meminjam buku ini yang bisa memberi ulasan.</p>
            @endif

            <div class="mt-6">
                @forelse ($reviews as $review)
                    <div class="border-t border-slate-100 py-4">
                        <p class="font-semibold text-slate-800">{{ $review->user->name }}</p>
                        <p class="text-sm text-slate-500">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            · {{ $review->created_at->diffForHumans() }}
                        </p>
                        @if ($review->comment)
                            <p class="mt-2 break-words text-slate-700">{{ $review->comment }}</p>
                        @endif
                        @if (auth()->user()?->isAdmin() || $review->user_id === auth()->id())
                            <x-confirm-form
                                :action="route('reviews.destroy', $review)"
                                method="DELETE"
                                variant="danger"
                                title="Hapus ulasan ini?"
                                :message="'Ulasan '.$review->user->name.' akan dihapus permanen.'"
                                confirm-text="Ya, hapus"
                                class="mt-2 text-sm font-medium text-rose-700 hover:underline">
                                Hapus ulasan
                            </x-confirm-form>
                        @endif
                    </div>
                @empty
                    <p class="border-t border-slate-100 pt-4 text-slate-500">Belum ada ulasan.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>
