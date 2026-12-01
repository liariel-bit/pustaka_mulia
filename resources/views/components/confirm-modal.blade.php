<div x-data="{ open: false, action: '', name: '' }"
     @confirm-delete.window="open = true; action = $event.detail.action; name = $event.detail.name"
     @keydown.escape.window="open = false"
     x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-slate-900/50" @click="open = false"></div>
    <div x-show="open" x-transition class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="flex gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600">
                <x-icon name="trash" class="h-5 w-5" />
            </span>
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Hapus data ini?</h3>
                <p class="mt-1 text-sm text-slate-600">
                    <span class="font-medium text-slate-800" x-text="name"></span> akan dihapus permanen dan tidak bisa dikembalikan.
                </p>
            </div>
        </div>
        <form method="POST" :action="action" x-data="{ loading: false }" @submit="loading = true" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" @click="open = false" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</button>
            <button type="submit" :disabled="loading"
                    class="inline-flex items-center gap-2 rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 focus-visible:ring-offset-2 disabled:opacity-70">
                <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                Hapus
            </button>
        </form>
    </div>
</div>
