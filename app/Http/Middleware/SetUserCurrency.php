<?php

namespace App\Http\Middleware;

use App\Services\CurrencyService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetUserCurrency
{
    public function handle(Request $request, Closure $next): Response
    {
        $currency = auth()->check() ? (auth()->user()->currency ?? 'IDR') : 'IDR';

        View::share('currentCurrency', $currency);
        View::share('currencySymbol', CurrencyService::symbol($currency));
        View::share('currencyList', CurrencyService::all());

        return $next($request);
    }
}
