<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    /**
     * Set currency preference.
     */
    public function set(Request $request)
    {
        $request->validate([
            'currency' => 'required|string|in:USD,NPR,EUR,GBP,INR',
        ]);

        session()->put('currency', $request->currency);

        return response()->json([
            'success' => true,
            'message' => 'Currency updated successfully!',
            'currency' => $request->currency,
        ]);
    }
}
