<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::with('category')
            ->where('user_id', Auth::id())
            ->where('period_month', now()->month)
            ->where('period_year', now()->year)
            ->get();

        $categories = Category::availableFor(Auth::id(), 'expense');

        return view('budgets.index', compact('budgets', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        Budget::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'category_id' => $validated['category_id'],
                'period_month' => now()->month,
                'period_year' => now()->year,
            ],
            ['amount' => $validated['amount']]
        );

        return redirect()->route('budgets.index')->with('status', 'Anggaran berhasil disimpan.');
    }

    public function update(Request $request, Budget $budget)
    {
        $this->authorizeOwner($budget);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $budget->update($validated);

        return redirect()->route('budgets.index')->with('status', 'Anggaran berhasil diperbarui.');
    }

    public function destroy(Budget $budget)
    {
        $this->authorizeOwner($budget);
        $budget->delete();

        return redirect()->route('budgets.index')->with('status', 'Anggaran berhasil dihapus.');
    }

    private function authorizeOwner(Budget $budget): void
    {
        abort_unless($budget->user_id === Auth::id(), 403);
    }
}
