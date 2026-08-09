<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #1e293b; }
        h1 { font-size: 18px; margin-bottom: 0; color: #4f46e5; }
        .subtitle { color: #64748b; margin-top: 2px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e2e8f0; padding: 6px 8px; text-align: left; }
        th { background: #eef2ff; color: #4338ca; }
        .summary { display: table; width: 100%; margin-bottom: 15px; }
        .summary-box { display: table-cell; width: 33%; padding: 10px; }
        .income { color: #16a34a; font-weight: bold; }
        .expense { color: #dc2626; font-weight: bold; }
        .balance { color: #4f46e5; font-weight: bold; }
        .text-right { text-align: right; }
        .footer { margin-top: 20px; font-size: 10px; color: #94a3b8; }
    </style>
</head>
<body>
    <h1>Laporan Buku Kas Digital</h1>
    <p class="subtitle">Atas nama: {{ $user->name }} &bull; Dicetak: {{ $generatedAt->format('d F Y H:i') }}</p>

    <div class="summary">
        <div class="summary-box">
            Total Pemasukan<br>
            <span class="income">{{ \App\Services\CurrencyService::format($totalIncome, $currency) }}</span>
        </div>
        <div class="summary-box">
            Total Pengeluaran<br>
            <span class="expense">{{ \App\Services\CurrencyService::format($totalExpense, $currency) }}</span>
        </div>
        <div class="summary-box">
            Saldo Akhir<br>
            <span class="balance">{{ \App\Services\CurrencyService::format($balance, $currency) }}</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tipe</th>
                <th>Kategori</th>
                <th>Dompet</th>
                <th>Catatan</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
            <tr>
                <td>{{ $t->transaction_date->format('d-m-Y') }}</td>
                <td>{{ $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                <td>{{ $t->category->name ?? '-' }}</td>
                <td>{{ $t->wallet->name ?? '-' }}</td>
                <td>{{ $t->note ?? '-' }}</td>
                <td class="text-right">{{ \App\Services\CurrencyService::format($t->amount, $currency) }}</td>
            </tr>
            @empty
            <tr><td colspan="6">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Dibuat otomatis oleh Buku Kas Digital &mdash; data tersimpan aman di Supabase.</p>
</body>
</html>
