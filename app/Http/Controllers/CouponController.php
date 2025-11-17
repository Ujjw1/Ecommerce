<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Apply coupon code.
     */
    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid coupon code.',
            ], 404);
        }

        // Get cart subtotal
        $cart = session()->get('cart', []);
        $subtotal = 0;
        
        foreach ($cart as $productId => $item) {
            $product = \App\Models\Product::find($productId);
            if ($product && $product->is_active) {
                $subtotal += $product->price * $item['quantity'];
            }
        }

        if (!$coupon->isValid($subtotal)) {
            return response()->json([
                'success' => false,
                'message' => 'This coupon is not valid or has expired.',
            ], 400);
        }

        $discount = $coupon->calculateDiscount($subtotal);

        // Store coupon in session
        session()->put('applied_coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'discount' => $discount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied successfully!',
            'coupon' => [
                'code' => $coupon->code,
                'name' => $coupon->name,
                'discount' => $discount,
            ],
        ]);
    }

    /**
     * Remove applied coupon.
     */
    public function remove()
    {
        session()->forget('applied_coupon');

        return response()->json([
            'success' => true,
            'message' => 'Coupon removed successfully!',
        ]);
    }
}
