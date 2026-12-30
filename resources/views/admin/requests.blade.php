<x-admin-layout title="Request buku">
    <x-page-header title="Request buku" subtitle="Buku yang diminta anggota." />
    <div class="overflow-x-auto rounded-xl border bg-white">
        <table class="min-w-full text-sm">
            <tbody class="divide-y divide-slate-200">
                @forelse ($requests as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->user->name }}</td>
                        <td class="px-4 py-3"><strong>{{ $item->title }}</strong><br>{{ $item->author }}<br><span class="text-slate-500">{{ $item->reason }}</span></td>
                        <td class="px-4 py-3">{{ ucfirst($item->status) }}</td>
                        <td class="px-4 py-3">
                            @if ($item->status === 'menunggu')
                                <form method="POST" action="{{ route('admin.requests.update', $item) }}" class="flex justify-end gap-2">
                                    @csrf @method('PATCH')
                                    <button name="status" value="disetujui" class="rounded-lg bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white">Setujui</button>
                                    <button name="status" value="ditolak" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold">Tolak</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-6 text-slate-500">Belum ada request.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $requests->links('vendor.pagination.pustaka') }}</div>
</x-admin-layout>
