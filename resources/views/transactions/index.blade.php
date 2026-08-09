<x-app-layout title="Transaksi">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <h2 class="text-lg font-semibold text-slate-800">Riwayat Transaksi</h2>
        <div class="flex gap-2">
            <a href="{{ route('export.pdf') }}" class="px-3 py-2 text-xs font-medium border border-slate-300 rounded-lg hover:bg-slate-50">⬇️ PDF</a>
            <a href="{{ route('export.excel') }}" class="px-3 py-2 text-xs font-medium border border-slate-300 rounded-lg hover:bg-slate-50">⬇️ Excel</a>
            <a href="{{ route('transactions.create') }}" class="px-4 py-2 text-xs font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">+ Tambah Transaksi</a>
        </div>
    </div>

    <!-- Filter & Search -->
    <form method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <div class="lg:col-span-2">
            <label class="block text-xs font-medium text-slate-500 mb-1">Cari Catatan</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kata kunci..."
                   class="w-full text-sm rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Tanggal</label>
            <select name="date_filter" onchange="this.form.submit()" class="w-full text-sm rounded-lg border border-slate-300 px-3 py-2">
                <option value="">Semua</option>
                <option value="today" {{ request('date_filter')==='today'?'selected':'' }}>Hari Ini</option>
                <option value="week" {{ request('date_filter')==='week'?'selected':'' }}>Minggu Ini</option>
                <option value="month" {{ request('date_filter')==='month'?'selected':'' }}>Bulan Ini</option>
                <option value="custom" {{ request('date_filter')==='custom'?'selected':'' }}>Rentang Kustom</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Kategori</label>
            <select name="category_id" onchange="this.form.submit()" class="w-full text-sm rounded-lg border border-slate-300 px-3 py-2">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string)request('category_id')===(string)$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Tipe</label>
            <select name="type" onchange="this.form.submit()" class="w-full text-sm rounded-lg border border-slate-300 px-3 py-2">
                <option value="">Semua Tipe</option>
                <option value="income" {{ request('type')==='income'?'selected':'' }}>Pemasukan</option>
                <option value="expense" {{ request('type')==='expense'?'selected':'' }}>Pengeluaran</option>
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full text-sm font-medium bg-slate-800 text-white rounded-lg py-2 hover:bg-slate-900">Terapkan</button>
        </div>

        @if(request('date_filter') === 'custom')
        <div class="lg:col-span-3">
            <label class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full text-sm rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div class="lg:col-span-3">
            <label class="block text-xs font-medium text-slate-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full text-sm rounded-lg border border-slate-300 px-3 py-2">
        </div>
        @endif
    </form>

    <!-- List -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="divide-y divide-slate-100">
            @forelse($transactions as $t)
                <div class="flex items-center justify-between p-4 hover:bg-slate-50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-bold shrink-0"
                             style="background-color: {{ $t->category->color ?? '#64748b' }}">
                            {{ strtoupper(substr($t->category->name ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $t->category->name ?? 'Tanpa kategori' }}</p>
                            <p class="text-xs text-slate-400">{{ $t->transaction_date->format('d M Y') }} &bull; {{ $t->wallet->name ?? '-' }}{{ $t->note ? ' • '.$t->note : '' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-semibold {{ $t->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $t->type === 'income' ? '+' : '-' }} {{ \App\Services\CurrencyService::format($t->amount, $currentCurrency) }}
                        </span>
                        <a href="{{ route('transactions.edit', $t) }}" class="text-slate-400 hover:text-indigo-600 text-sm">✏️</a>
                        <form method="POST" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-red-600 text-sm">🗑️</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-400 py-10 text-center">Tidak ada transaksi yang cocok dengan filter.</p>
            @endforelse
        </div>
    </div>

    <div class="mt-4">{{ $transactions->links() }}</div>
</x-app-layout>
