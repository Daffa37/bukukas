<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $wallets = Auth::user()->wallets()->withCount('transactions')->get();

        return view('wallets.index', compact('wallets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $wallet = Wallet::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_default' => ! Auth::user()->wallets()->exists(),
        ]);

        return redirect()->route('wallets.index')->with('status', 'Dompet "'.$wallet->name.'" berhasil dibuat.');
    }

    public function update(Request $request, Wallet $wallet)
    {
        $this->authorizeOwner($wallet);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $wallet->update($validated);

        return redirect()->route('wallets.index')->with('status', 'Dompet berhasil diperbarui.');
    }

    public function destroy(Wallet $wallet)
    {
        $this->authorizeOwner($wallet);

        if (Auth::user()->wallets()->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu dompet aktif.');
        }

        // Hapus juga seluruh transaksi terkait dompet ini (konfirmasi dilakukan di frontend)
        $wallet->transactions()->delete();
        $wallet->delete();

        return redirect()->route('wallets.index')->with('status', 'Dompet dan transaksi terkait berhasil dihapus.');
    }

    private function authorizeOwner(Wallet $wallet): void
    {
        abort_unless($wallet->user_id === Auth::id(), 403);
    }
}
