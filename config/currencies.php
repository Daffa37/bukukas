<?php

/**
 * Semua nominal transaksi disimpan di database dalam mata uang BASE (IDR).
 * Nilai "rate" di bawah adalah: 1 IDR = X mata uang tersebut.
 * User bisa memilih mata uang tampilan mereka sendiri (kolom users.currency),
 * lalu seluruh dashboard/grafik/laporan dikonversi otomatis memakai rate ini.
 *
 * Silakan update rate secara berkala, atau sambungkan ke API kurs (mis. exchangerate.host)
 * dari App\Services\CurrencyService jika ingin kurs real-time.
 */

return [
    'base' => 'IDR',

    'list' => [
        'IDR' => ['name' => 'Rupiah Indonesia', 'symbol' => 'Rp', 'rate' => 1,        'decimals' => 0],
        'USD' => ['name' => 'US Dollar',        'symbol' => '$',  'rate' => 0.000062, 'decimals' => 2],
        'EUR' => ['name' => 'Euro',              'symbol' => '€',  'rate' => 0.000058, 'decimals' => 2],
        'SGD' => ['name' => 'Singapore Dollar',  'symbol' => 'S$', 'rate' => 0.000083, 'decimals' => 2],
        'MYR' => ['name' => 'Ringgit Malaysia',  'symbol' => 'RM', 'rate' => 0.00029,  'decimals' => 2],
        'JPY' => ['name' => 'Yen Jepang',        'symbol' => '¥',  'rate' => 0.0096,   'decimals' => 0],
        'AUD' => ['name' => 'Dolar Australia',   'symbol' => 'A$', 'rate' => 0.000097, 'decimals' => 2],
        'GBP' => ['name' => 'Poundsterling',     'symbol' => '£',  'rate' => 0.000049, 'decimals' => 2],
    ],
];
