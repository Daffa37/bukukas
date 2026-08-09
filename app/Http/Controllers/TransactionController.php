<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $user->transactions()->with(['category', 'wallet']);

        // Filter berdasarkan tanggal
        $dateFilter = $request->get('date_filter');
        if ($dateFilter === 'today') {
            $query->whereDate('transaction_date', today());
        } elseif ($dateFilter === 'week') {
            $query->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($dateFilter === 'month') {
            $query->whereMonth('transaction_date', now()->month)->whereYear('transaction_date', now()->year);
        } elseif ($dateFilter === 'custom' && $request->filled(['start_date', 'end_date'])) {
            $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan wallet
        if ($request->filled('wallet_id')) {
            $query->where('wallet_id', $request->wallet_id);
        }

        // Filter berdasarkan tipe
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Pencarian kata kunci pada catatan
        if ($request->filled('search')) {
            $query->where('note', 'ilike', '%'.$request->search.'%');
        }

        $transactions = $query->orderByDesc('transaction_date')->orderByDesc('id')->paginate(15)->withQueryString();

        $categories = Category::availableFor($user->id);
        $wallets = $user->wallets;

        return view('transactions.index', compact('transactions', 'categories', 'wallets'));
    }

    public function create()
    {
        $user = Auth::user();
        $categories = Category::availableFor($user->id);
        $wallets = $user->wallets;

        return view('transactions.create', compact('categories', 'wallets'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'wallet_id' => ['required', 'exists:wallets,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['required', 'date'],
        ]);

        $this->authorizeWallet($validated['wallet_id']);

        // Nominal diinput dalam mata uang tampilan user -> konversi ke base (IDR) sebelum disimpan
        $amountInBase = CurrencyService::toBase((float) $validated['amount'], $user->currency);

        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $validated['wallet_id'],
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'amount' => $amountInBase,
            'note' => $validated['note'] ?? null,
            'transaction_date' => $validated['transaction_date'],
        ]);

        return redirect()->route('transactions.index')->with('status', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Transaction $transaction)
    {
        $this->authorizeOwner($transaction);

        $user = Auth::user();
        $categories = Category::availableFor($user->id);
        $wallets = $user->wallets;

        return view('transactions.edit', compact('transaction', 'categories', 'wallets'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $this->authorizeOwner($transaction);
        $user = Auth::user();

        $validated = $request->validate([
            'wallet_id' => ['required', 'exists:wallets,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['required', 'date'],
        ]);

        $this->authorizeWallet($validated['wallet_id']);

        $amountInBase = CurrencyService::toBase((float) $validated['amount'], $user->currency);

        $transaction->update([
            'wallet_id' => $validated['wallet_id'],
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'amount' => $amountInBase,
            'note' => $validated['note'] ?? null,
            'transaction_date' => $validated['transaction_date'],
        ]);

        return redirect()->route('transactions.index')->with('status', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorizeOwner($transaction);
        $transaction->delete();

        return redirect()->route('transactions.index')->with('status', 'Transaksi berhasil dihapus.');
    }

    private function authorizeOwner(Transaction $transaction): void
    {
        abort_unless($transaction->user_id === Auth::id(), 403);
    }

    private function authorizeWallet(int $walletId): void
    {
        abort_unless(Wallet::where('id', $walletId)->where('user_id', Auth::id())->exists(), 403);
    }
}
