<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $currency = $user->currency ?? 'IDR';

        $totalIncome = $user->transactions()->income()->sum('amount');
        $totalExpense = $user->transactions()->expense()->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $recentTransactions = $user->transactions()
            ->with(['category', 'wallet'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $wallets = $user->wallets()->withCount('transactions')->get();

        $budgets = Budget::with('category')
            ->where('user_id', $user->id)
            ->where('period_month', now()->month)
            ->where('period_year', now()->year)
            ->get();

        return view('dashboard', [
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'recentTransactions' => $recentTransactions,
            'wallets' => $wallets,
            'budgets' => $budgets,
            'currency' => $currency,
        ]);
    }

    /**
     * Endpoint AJAX untuk data 4 jenis grafik, dengan filter periode.
     * range: 7d | 30d | 3m | 1y
     */
    public function chartData(Request $request)
    {
        $user = Auth::user();
        $range = $request->get('range', '30d');

        [$startDate, $groupFormat] = match ($range) {
            '7d' => [now()->subDays(6)->startOfDay(), 'day'],
            '30d' => [now()->subDays(29)->startOfDay(), 'day'],
            '3m' => [now()->subMonths(3)->startOfDay(), 'week'],
            '1y' => [now()->subYear()->startOfDay(), 'month'],
            default => [now()->subDays(29)->startOfDay(), 'day'],
        };

        $transactions = $user->transactions()
            ->with('category')
            ->where('transaction_date', '>=', $startDate)
            ->orderBy('transaction_date')
            ->get();

        // 1. PIE CHART - distribusi pengeluaran per kategori
        $pie = $transactions->where('type', 'expense')
            ->groupBy(fn ($t) => $t->category->name ?? 'Lainnya')
            ->map(function ($group, $name) {
                return [
                    'label' => $name,
                    'value' => (float) $group->sum('amount'),
                    'color' => optional($group->first()->category)->color ?? '#64748b',
                ];
            })->values();

        // 2. BAR CHART - tren pengeluaran per periode (harian/mingguan/bulanan)
        $bar = $this->groupByPeriod($transactions->where('type', 'expense'), $groupFormat);

        // 3. LINE CHART - tren akumulasi saldo
        $daily = $transactions->groupBy(fn ($t) => $t->transaction_date->format('Y-m-d'));
        $runningBalance = 0;
        $line = [];
        foreach ($daily->sortKeys() as $date => $items) {
            $income = $items->where('type', 'income')->sum('amount');
            $expense = $items->where('type', 'expense')->sum('amount');
            $runningBalance += ($income - $expense);
            $line[] = [
                'date' => $date,
                'balance' => (float) $runningBalance,
            ];
        }

        // 4. DOUGHNUT CHART - pemasukan vs pengeluaran
        $doughnut = [
            'income' => (float) $transactions->where('type', 'income')->sum('amount'),
            'expense' => (float) $transactions->where('type', 'expense')->sum('amount'),
        ];

        return response()->json([
            'currency' => $user->currency ?? 'IDR',
            'symbol' => CurrencyService::symbol($user->currency ?? 'IDR'),
            'pie' => $pie,
            'bar' => $bar,
            'line' => $line,
            'doughnut' => $doughnut,
        ]);
    }

    private function groupByPeriod($items, string $format): array
    {
        $grouped = $items->groupBy(function ($t) use ($format) {
            return match ($format) {
                'day' => $t->transaction_date->format('Y-m-d'),
                'week' => $t->transaction_date->startOfWeek()->format('Y-m-d'),
                'month' => $t->transaction_date->format('Y-m'),
                default => $t->transaction_date->format('Y-m-d'),
            };
        });

        $result = [];
        foreach ($grouped->sortKeys() as $period => $group) {
            $result[] = [
                'period' => $period,
                'total' => (float) $group->sum('amount'),
            ];
        }

        return $result;
    }
}
