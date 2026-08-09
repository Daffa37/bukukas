<?php

namespace App\Services;

class CurrencyService
{
    /**
     * Konversi nominal dari base currency (IDR) ke mata uang tujuan.
     */
    public static function convert(float $amountInBase, ?string $toCurrency = null): float
    {
        $toCurrency = $toCurrency ?? config('currencies.base');
        $rate = config("currencies.list.$toCurrency.rate", 1);

        return $amountInBase * $rate;
    }

    /**
     * Konversi nominal dari mata uang tertentu KEMBALI ke base currency (IDR)
     * — dipakai saat user input transaksi dalam mata uang pilihannya.
     */
    public static function toBase(float $amount, ?string $fromCurrency = null): float
    {
        $fromCurrency = $fromCurrency ?? config('currencies.base');
        $rate = config("currencies.list.$fromCurrency.rate", 1);

        if ($rate == 0) {
            return $amount;
        }

        return $amount / $rate;
    }

    /**
     * Format nominal (dalam base/IDR) menjadi string sesuai mata uang user.
     */
    public static function format(float $amountInBase, ?string $currency = null): string
    {
        $currency = $currency ?? config('currencies.base');
        $meta = config("currencies.list.$currency", config('currencies.list.IDR'));

        $converted = self::convert($amountInBase, $currency);

        $formatted = number_format($converted, $meta['decimals'], ',', '.');

        return $meta['symbol'].' '.$formatted;
    }

    public static function symbol(?string $currency = null): string
    {
        $currency = $currency ?? config('currencies.base');

        return config("currencies.list.$currency.symbol", 'Rp');
    }

    public static function all(): array
    {
        return config('currencies.list');
    }
}
