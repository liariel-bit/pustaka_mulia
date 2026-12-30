<x-admin-layout title="Peminjaman">
    <x-breadcrumb :items="['Dashboard' => route('admin.dashboard'), 'Peminjaman' => null]" />
    <x-page-header title="Peminjaman" subtitle="Pantau siapa meminjam buku apa, dan kapan harus kembali." />

    @if ($pengajuan > 0 && $status !== 'pengajuan')
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-3 text-sm text-indigo-800">
            <span><strong>{{ $pengajuan }}</strong> pengajuan peminjaman menunggu persetujuanmu.</span>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'pengajuan', 'page' => null]) }}" class="font-semibold hover:underline">Lihat pengajuan</a>
        </div>
    @endif

    @if ($menunggu > 0 && $status !== 'pengembalian')
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
            <span><strong>{{ $menunggu }}</strong> pengembalian buku menunggu konfirmasimu.</span>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'pengembalian', 'page' => null]) }}" class="font-semibold hover:underline">Lihat pengembalian</a>
        </div>
    @endif

    <div class="mb-4 mt-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-1 rounded-lg bg-slate-100 p-1 text-sm">
            @foreach ([null => 'Semua', 'pengajuan' => 'Pengajuan', 'siap' => 'Siap diambil', 'pengembalian' => 'Pengembalian', 'dipinjam' => 'Dipinjam', 'terlambat' => 'Terlambat', 'dikembalikan' => 'Dikembalikan', 'hilang-rusak' => 'Hilang/rusak', 'denda' => 'Denda belum lunas', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'] as $key => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $key, 'page' => null]) }}"
                   class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 font-medium {{ (string) $status === (string) $key ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    {{ $label }}
                    @if ($key === 'pengajuan' && $pengajuan > 0)
                        <span class="rounded-full bg-indigo-600 px-1.5 text-xs font-semibold text-white">{{ $pengajuan }}</span>
                    @elseif ($key === 'pengembalian' && $menunggu > 0)
                        <span class="rounded-full bg-sky-600 px-1.5 text-xs font-semibold text-white">{{ $menunggu }}</span>
                    @elseif ($key === 'siap' && $siap > 0)
                        <span class="rounded-full bg-sky-600 px-1.5 text-xs font-semibold text-white">{{ $siap }}</span>
                    @elseif ($key === 'denda' && $denda > 0)
                        <span class="rounded-full bg-rose-600 px-1.5 text-xs font-semibold text-white">{{ $denda }}</span>
                    @endif
                </a>
            @endforeach
        </div>
        <x-search-form placeholder="Cari anggota, NIM, atau buku" />
    </div>

    <x-input-error :messages="$errors->all()" class="mb-4" />

    @if ($loans->isEmpty())
        <x-empty-state icon="clock" title="Belum ada data peminjaman" text="Data akan muncul di sini setelah anggota meminjam buku." />
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Anggota</th>
                        <th class="px-4 py-3 font-medium">Buku</th>
                        <th class="px-4 py-3 font-medium">Tanggal pinjam</th>
                        <th class="px-4 py-3 font-medium">Jatuh tempo</th>
                        <th class="px-4 py-3 font-medium">Dikembalikan</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 text-right font-medium">Denda</th>
                        <th class="px-4 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($loans as $loan)
                        @php $sudahDisetujui = $loan->sudahTerjadi(); @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $loan->user->name }}
                                @if ($loan->nim)
                                    <div class="mt-1 text-xs font-normal text-slate-500">{{ $loan->nim }} · {{ $loan->prodi }}<br>{{ $loan->phone }}</div>
                                @endif
                                @if ($loan->ktm_photo)
                                    <a href="{{ route('admin.loans.ktm', $loan) }}" target="_blank" class="text-xs font-semibold text-teal-700 hover:underline">Lihat KTM</a>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $loan->book->title }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                @if ($sudahDisetujui) <x-date :value="$loan->loan_date" /> @else - @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                @if ($sudahDisetujui) <x-date :value="$loan->due_date" /> @else - @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600"><x-date :value="$loan->return_date" /></td>
                            <td class="px-4 py-3"><x-loan-status :loan="$loan" />
                                @if ($loan->reject_reason) <p class="mt-1 max-w-48 text-xs text-slate-500">{{ $loan->reject_reason }}</p> @endif
                                @if ($loan->status === 'siap_diambil') <p class="mt-1 text-xs text-slate-500">sampai <x-date :value="$loan->pickup_deadline" /></p> @endif
                                @if ($loan->extended_count > 0) <p class="mt-1 text-xs text-slate-500">Diperpanjang {{ $loan->extended_count }}x</p> @endif
                            </td>
                            <td class="px-4 py-3 text-right text-slate-600"><x-loan-fine :loan="$loan" /></td>
                            <td class="px-4 py-3 text-right">
                                @if ($loan->status === 'diajukan')
                                    <div class="flex justify-end gap-2">
                                        <x-confirm-form
                                            :action="route('admin.loans.approve-loan', $loan)"
                                            method="PATCH"
                                            title="Setujui peminjaman?"
                                            :message="$loan->user->name.' punya waktu '.config('perpustakaan.batas_ambil').' hari untuk mengambil '.$loan->book->title.'. Stok buku berkurang 1.'"
                                            confirm-text="Ya, setujui"
                                            class="rounded-lg bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-800">
                                            Setujui
                                        </x-confirm-form>
                                        <x-confirm-form
                                            :action="route('admin.loans.reject-loan', $loan)"
                                            method="PATCH"
                                            variant="danger"
                                            title="Tolak peminjaman?"
                                            :message="'Pengajuan '.$loan->user->name.' untuk meminjam '.$loan->book->title.' akan ditolak.'"
                                            confirm-text="Ya, tolak"
                                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Tolak
                                            <x-slot:fields>
                                                <x-input-label for="alasan-{{ $loan->id }}" value="Alasan penolakan" />
                                                <textarea id="alasan-{{ $loan->id }}" name="reject_reason" rows="3" maxlength="300" required placeholder="Contoh: foto KTM tidak terbaca" class="block w-full text-sm"></textarea>
                                            </x-slot:fields>
                                        </x-confirm-form>
                                    </div>
                                @elseif ($loan->status === 'siap_diambil')
                                    <x-confirm-form
                                        :action="route('admin.loans.pickup', $loan)"
                                        method="PATCH"
                                        title="Buku sudah diambil?"
                                        :message="'Cocokkan KTM '.$loan->user->name.' sebelum menyerahkan '.$loan->book->title.'. Masa pinjam '.config('perpustakaan.masa_pinjam').' hari dihitung mulai hari ini.'"
                                        confirm-text="Ya, sudah diambil"
                                        class="whitespace-nowrap bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-800">
                                        Sudah diambil
                                    </x-confirm-form>
                                @elseif ($loan->status === 'dipinjam')
                                    <div class="flex flex-col items-end gap-2">
                                    <x-confirm-form
                                        :action="route('admin.loans.approve-return', $loan)"
                                        method="PATCH"
                                        title="Terima buku ini?"
                                        :message="'Pastikan buku '.$loan->book->title.' dari '.$loan->user->name.' sudah kamu terima. Stok buku akan bertambah 1.'.($loan->dendaBerjalan() > 0 ? ' Denda keterlambatan Rp'.number_format($loan->dendaBerjalan(), 0, ',', '.').'.' : '')"
                                        confirm-text="Ya, sudah diterima"
                                        :class="'whitespace-nowrap px-3 py-1.5 text-xs font-semibold '.($loan->return_requested_at ? 'bg-teal-700 text-white hover:bg-teal-800' : 'border border-slate-300 text-slate-700 hover:bg-slate-50')">
                                        Terima buku
                                    </x-confirm-form>
                                    <x-confirm-form
                                        :action="route('admin.loans.damage', $loan)"
                                        method="PATCH"
                                        variant="danger"
                                        title="Buku hilang atau rusak?"
                                        :message="'Peminjaman '.$loan->book->title.' oleh '.$loan->user->name.' akan ditutup.'.($loan->dendaBerjalan() > 0 ? ' Denda telat Rp'.number_format($loan->dendaBerjalan(), 0, ',', '.').' ditambahkan ke tagihan.' : '')"
                                        confirm-text="Simpan"
                                        class="whitespace-nowrap text-xs font-medium text-slate-600 hover:underline">
                                        Hilang/rusak
                                        <x-slot:fields>
                                            <div class="space-y-4" x-data="{ kondisi: 'hilang' }">
                                                <div>
                                                    <x-input-label for="kondisi-{{ $loan->id }}" value="Kondisi" />
                                                    <x-select id="kondisi-{{ $loan->id }}" name="kondisi" x-model="kondisi">
                                                        <option value="hilang">Hilang</option>
                                                        <option value="rusak">Rusak</option>
                                                    </x-select>
                                                </div>
                                                <div>
                                                    <x-input-label for="biaya-{{ $loan->id }}" value="Biaya ganti (Rp, angka saja)" />
                                                    <x-text-input id="biaya-{{ $loan->id }}" name="replacement_fee" type="number" min="0" max="10000000" placeholder="85000" required />
                                                </div>
                                                <label x-show="kondisi === 'rusak'" class="flex items-center gap-2 text-sm text-slate-700">
                                                    <input type="checkbox" name="masih_layak" value="1"> Masih layak dipinjamkan (stok kembali)
                                                </label>
                                            </div>
                                        </x-slot:fields>
                                    </x-confirm-form>
                                    </div>
                                @elseif ($loan->punyaDendaBelumLunas())
                                    <x-confirm-form
                                        :action="route('admin.loans.pay-fine', $loan)"
                                        method="PATCH"
                                        title="Tandai denda lunas?"
                                        :message="'Pastikan '.$loan->user->name.' sudah membayar denda Rp'.number_format($loan->fine, 0, ',', '.').'.'"
                                        confirm-text="Ya, lunas"
                                        class="whitespace-nowrap bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-800">
                                        Tandai lunas
                                    </x-confirm-form>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $loans->links('vendor.pagination.pustaka') }}</div>
    @endif
</x-admin-layout>
