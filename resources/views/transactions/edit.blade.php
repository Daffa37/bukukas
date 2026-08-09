<x-app-layout title="Edit Transaksi">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-lg font-semibold text-slate-800 mb-6">Edit Transaksi</h2>
        <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="space-y-4">
            @method('PUT')
            @include('transactions._form')
            <div class="flex justify-end gap-2 pt-4">
                <a href="{{ route('transactions.index') }}" class="px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg">Batal</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Perbarui Transaksi</button>
            </div>
        </form>
    </div>
</x-app-layout>
