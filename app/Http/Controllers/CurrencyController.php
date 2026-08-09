<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CurrencyController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'currency' => ['required', 'string', 'in:'.implode(',', array_keys(config('currencies.list')))],
        ]);

        Auth::user()->update(['currency' => $validated['currency']]);

        return back()->with('status', 'Mata uang berhasil diganti ke '.$validated['currency'].'.');
    }
}
