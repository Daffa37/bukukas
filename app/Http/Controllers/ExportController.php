<?php

namespace App\Http\Controllers;

use App\Exports\TransactionsExport;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    private function filteredTransactions(Request $request)
    {
        $user = Auth::user();
        $query = $user->transactions()->with(['category', 'wallet']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        }

        return $query->orderBy('transaction_date')->get();
    }

    public function pdf(Request $request)
    {
        $user = Auth::user();
        $transactions = $this->filteredTransactions($request);
        $currency = $user->currency ?? 'IDR';

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');

        $pdf = Pdf::loadView('exports.pdf', [
            'user' => $user,
            'transactions' => $transactions,
            'currency' => $currency,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $totalIncome - $totalExpense,
            'generatedAt' => now(),
        ])->setPaper('a4');

        return $pdf->download('laporan-buku-kas-'.now()->format('Y-m-d').'.pdf');
    }

    public function excel(Request $request)
    {
        $transactions = $this->filteredTransactions($request);
        $currency = Auth::user()->currency ?? 'IDR';

        return Excel::download(
            new TransactionsExport($transactions, $currency),
            'laporan-buku-kas-'.now()->format('Y-m-d').'.xlsx'
        );
    }

    /**
     * Ekspor data pribadi (semua riwayat transaksi milik user) dalam CSV untuk arsip pribadi.
     */
    public function personalData(Request $request)
    {
        $user = Auth::user();
        $transactions = $user->transactions()->with(['category', 'wallet'])->orderBy('transaction_date')->get();
        $currency = $user->currency ?? 'IDR';

        $filename = 'data-pribadi-'.$user->id.'-'.now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($transactions, $currency) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Tipe', 'Kategori', 'Dompet', 'Catatan', "Nominal ($currency)"]);

            foreach ($transactions as $t) {
                fputcsv($handle, [
                    $t->transaction_date->format('Y-m-d'),
                    $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                    $t->category->name ?? '-',
                    $t->wallet->name ?? '-',
                    $t->note ?? '-',
                    number_format(CurrencyService::convert((float) $t->amount, $currency), 2, '.', ''),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
