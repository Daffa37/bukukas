<x-app-layout title="Dompet Saya">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-slate-800">Kelola Dompet</h2>
        <button onclick="document.getElementById('modal-new-wallet').classList.remove('hidden')"
                class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">+ Dompet Baru</button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($wallets as $w)
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $w->name }}</p>
                        @if($w->is_default)
                            <span class="inline-block mt-1 text-[10px] font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">Dompet Utama</span>
                        @endif
                    </div>
                    <span class="text-2xl">👛</span>
                </div>
                <p class="text-sm text-slate-500 mb-1">{{ $w->description ?: 'Tidak ada deskripsi' }}</p>
                <p class="text-lg font-bold text-indigo-600 mb-4">{{ \App\Services\CurrencyService::format($w->balance, $currentCurrency) }}</p>
                <p class="text-xs text-slate-400 mb-4">{{ $w->transactions_count }} transaksi</p>
                <div class="flex gap-2">
                    <button onclick="document.getElementById('modal-edit-{{ $w->id }}').classList.remove('hidden')"
                            class="flex-1 text-xs font-medium border border-slate-300 rounded-lg py-2 hover:bg-slate-50">Edit</button>
                    <form method="POST" action="{{ route('wallets.destroy', $w) }}" class="flex-1" onsubmit="return confirm('Hapus dompet ini beserta seluruh transaksinya? Tindakan ini tidak bisa dibatalkan.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full text-xs font-medium border border-red-200 text-red-600 rounded-lg py-2 hover:bg-red-50">Hapus</button>
                    </form>
                </div>
            </div>

            <!-- Modal Edit -->
            <div id="modal-edit-{{ $w->id }}" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-2xl p-6 w-full max-w-sm">
                    <h3 class="font-semibold text-slate-800 mb-4">Edit Dompet</h3>
                    <form method="POST" action="{{ route('wallets.update', $w) }}" class="space-y-3">
                        @csrf @method('PUT')
                        <input type="text" name="name" value="{{ $w->name }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input type="text" name="description" value="{{ $w->description }}" placeholder="Deskripsi" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="document.getElementById('modal-edit-{{ $w->id }}').classList.add('hidden')" class="px-3 py-2 text-xs text-slate-600">Batal</button>
                            <button type="submit" class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal New Wallet -->
    <div id="modal-new-wallet" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 w-full max-w-sm">
            <h3 class="font-semibold text-slate-800 mb-4">Dompet Baru</h3>
            <form method="POST" action="{{ route('wallets.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Nama dompet, cth: Tabungan" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <input type="text" name="description" placeholder="Deskripsi (opsional)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-new-wallet').classList.add('hidden')" class="px-3 py-2 text-xs text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg">Buat Dompet</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
