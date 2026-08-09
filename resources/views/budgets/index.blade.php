<x-app-layout title="Anggaran">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Anggaran Bulan Ini</h2>
            <p class="text-sm text-slate-500">{{ now()->translatedFormat('F Y') }}</p>
        </div>
        <button onclick="document.getElementById('modal-new-budget').classList.remove('hidden')"
                class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">+ Atur Anggaran</button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($budgets as $b)
            @php
                $statusColor = match($b->status) {
                    'danger' => ['bg-red-50', 'text-red-600', 'bg-red-500'],
                    'warning' => ['bg-yellow-50', 'text-yellow-600', 'bg-yellow-500'],
                    default => ['bg-green-50', 'text-green-600', 'bg-green-500'],
                };
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full" style="background-color: {{ $b->category->color ?? '#64748b' }}"></span>
                        <p class="font-semibold text-slate-800 text-sm">{{ $b->category->name ?? '-' }}</p>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $statusColor[0] }} {{ $statusColor[1] }}">
                        {{ $b->percentage }}%
                    </span>
                </div>

                <div class="w-full bg-slate-100 rounded-full h-2 mb-3">
                    <div class="h-2 rounded-full {{ $statusColor[2] }}" style="width: {{ $b->percentage }}%"></div>
                </div>

                <p class="text-xs text-slate-500 mb-1">
                    Terpakai: <span class="font-semibold text-slate-700">{{ \App\Services\CurrencyService::format($b->spent, $currentCurrency) }}</span>
                </p>
                <p class="text-xs text-slate-500 mb-4">
                    Batas: <span class="font-semibold text-slate-700">{{ \App\Services\CurrencyService::format($b->amount, $currentCurrency) }}</span>
                </p>

                @if($b->status === 'danger')
                    <p class="text-xs text-red-600 font-medium mb-3">⚠️ Anggaran sudah terlampaui!</p>
                @elseif($b->status === 'warning')
                    <p class="text-xs text-yellow-600 font-medium mb-3">⚠️ Mendekati batas anggaran.</p>
                @endif

                <div class="flex gap-2">
                    <button onclick="document.getElementById('modal-budget-edit-{{ $b->id }}').classList.remove('hidden')"
                            class="flex-1 text-xs font-medium border border-slate-300 rounded-lg py-2 hover:bg-slate-50">Edit</button>
                    <form method="POST" action="{{ route('budgets.destroy', $b) }}" class="flex-1" onsubmit="return confirm('Hapus anggaran ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full text-xs font-medium border border-red-200 text-red-600 rounded-lg py-2 hover:bg-red-50">Hapus</button>
                    </form>
                </div>
            </div>

            <div id="modal-budget-edit-{{ $b->id }}" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-2xl p-6 w-full max-w-sm">
                    <h3 class="font-semibold text-slate-800 mb-4">Edit Anggaran: {{ $b->category->name ?? '-' }}</h3>
                    <form method="POST" action="{{ route('budgets.update', $b) }}" class="space-y-3">
                        @csrf @method('PUT')
                        <input type="number" step="0.01" name="amount" value="{{ $b->amount }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="document.getElementById('modal-budget-edit-{{ $b->id }}').classList.add('hidden')" class="px-3 py-2 text-xs text-slate-600">Batal</button>
                            <button type="submit" class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-400 col-span-full py-10 text-center">Belum ada anggaran yang diatur bulan ini.</p>
        @endforelse
    </div>

    <!-- Modal New Budget -->
    <div id="modal-new-budget" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 w-full max-w-sm">
            <h3 class="font-semibold text-slate-800 mb-4">Atur Anggaran Kategori</h3>
            <form method="POST" action="{{ route('budgets.store') }}" class="space-y-3">
                @csrf
                <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Pilih kategori pengeluaran</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <input type="number" step="0.01" min="1" name="amount" placeholder="Batas anggaran ({{ $currentCurrency }})" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-new-budget').classList.add('hidden')" class="px-3 py-2 text-xs text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
