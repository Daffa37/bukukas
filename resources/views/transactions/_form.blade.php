@csrf
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Transaksi</label>
        <div class="flex gap-3">
            <label class="flex-1">
                <input type="radio" name="type" value="expense" class="peer hidden" {{ old('type', $transaction->type ?? 'expense') === 'expense' ? 'checked' : '' }}>
                <div class="text-center py-2.5 rounded-lg border border-slate-300 text-sm font-medium cursor-pointer peer-checked:bg-red-50 peer-checked:border-red-400 peer-checked:text-red-600">
                    💸 Pengeluaran
                </div>
            </label>
            <label class="flex-1">
                <input type="radio" name="type" value="income" class="peer hidden" {{ old('type', $transaction->type ?? '') === 'income' ? 'checked' : '' }}>
                <div class="text-center py-2.5 rounded-lg border border-slate-300 text-sm font-medium cursor-pointer peer-checked:bg-green-50 peer-checked:border-green-400 peer-checked:text-green-600">
                    💰 Pemasukan
                </div>
            </label>
        </div>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Nominal ({{ $currentCurrency }})</label>
        <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount', isset($transaction) ? \App\Services\CurrencyService::convert($transaction->amount, $currentCurrency) : '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Dompet</label>
        <select name="wallet_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            @foreach($wallets as $w)
                <option value="{{ $w->id }}" {{ (string) old('wallet_id', $transaction->wallet_id ?? '') === (string) $w->id ? 'selected' : '' }}>{{ $w->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
        <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) old('category_id', $transaction->category_id ?? '') === (string) $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }} ({{ $cat->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
        <input type="date" name="transaction_date" value="{{ old('transaction_date', isset($transaction) ? $transaction->transaction_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
    </div>

    <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Catatan (opsional)</label>
        <input type="text" name="note" value="{{ old('note', $transaction->note ?? '') }}" placeholder="Contoh: Makan siang bersama tim"
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
    </div>
</div>
