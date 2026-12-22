<?php

namespace App\Http\Controllers;

class CurrencyController extends Controller
{
    /** Set the visitor's display currency. AUTO shows each product in its own currency. */
    public function set(string $code)
    {
        $code = strtoupper($code);
        if (in_array($code, ['ZAR', 'MZN'], true)) {
            session(['cur' => $code]);
        } else {
            session()->forget('cur');
        }

        return back();
    }
}
