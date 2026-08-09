<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Halaman Manajemen Profil & Data (self-service, bukan admin panel).
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_transactions' => $user->transactions()->count(),
            'total_wallets' => $user->wallets()->count(),
            'total_categories' => $user->categories()->count(),
            'joined_at' => $user->created_at,
        ];

        return view('profile.edit', compact('user', 'stats'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'Password berhasil diperbarui.');
    }

    /**
     * Hapus akun sendiri beserta seluruh data transaksi & dompet (cascade via FK).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete(); // cascade menghapus wallets, categories custom, transactions, budgets

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'Akun Anda beserta seluruh data telah dihapus permanen.');
    }
}
