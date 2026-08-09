<?php

namespace App\Exports;

use App\Services\CurrencyService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected Collection $transactions, protected string $currency)
    {
    }

    public function collection(): Collection
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Tipe', 'Kategori', 'Dompet', 'Catatan', 'Nominal ('.$this->currency.')'];
    }

    public function map($transaction): array
    {
        return [
            $transaction->transaction_date->format('d-m-Y'),
            $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
            $transaction->category->name ?? '-',
            $transaction->wallet->name ?? '-',
            $transaction->note ?? '-',
            number_format(CurrencyService::convert((float) $transaction->amount, $this->currency), 2, ',', '.'),
        ];
    }
}
