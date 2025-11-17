<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\TaxShippingService;
use App\Services\CurrencyService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the cart.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $subtotal = 0;

        $currency = session()->get('currency', 'USD');
        $currencyService = new CurrencyService();

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product && $product->is_active) {
                // Convert price to selected currency
                $price = $currencyService->convert($product->price, 'USD', $currency);
                $item['product'] = $product;
                $item['subtotal'] = $price * $item['quantity'];
                $subtotal += $item['subtotal'];
                $cartItems[$productId] = $item;
            }
        }

        // Calculate tax and shipping
        $taxShippingService = new TaxShippingService();
        $country = session()->get('shipping_country', 'Nepal');
        $tax = $taxShippingService->calculateTax($subtotal, $country);
        $shipping = $taxShippingService->calculateShipping($subtotal, $country);
        $estimatedDelivery = $taxShippingService->estimateDelivery($country);

        // Apply coupon discount
        $appliedCoupon = session()->get('applied_coupon');
        $discount = 0;
        if ($appliedCoupon) {
            $coupon = \App\Models\Coupon::find($appliedCoupon['id']);
            if ($coupon) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $total = $subtotal + $tax + $shipping - $discount;

        return view('cart.index', compact('cartItems', 'subtotal', 'tax', 'shipping', 'discount', 'total', 'currency', 'estimatedDelivery'));
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request, Product $product)
    {
        if (!$product->is_active) {
            return back()->with('error', 'Product is not available.');
        }

        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'quantity' => $quantity,
            ];
        }

        // Check stock availability
        if ($cart[$product->id]['quantity'] > $product->stock) {
            return back()->with('error', 'Insufficient stock available.');
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Product added to cart!');
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        if ($quantity <= 0) {
            unset($cart[$product->id]);
        } else {
            if ($quantity > $product->stock) {
                return back()->with('error', 'Insufficient stock available.');
            }
            $cart[$product->id]['quantity'] = $quantity;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    /**
     * Remove product from cart.
     */
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);
        unset($cart[$product->id]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product removed from cart!');
    }

    /**
     * Add product to cart and redirect to checkout (Buy Now).
     */
    public function buyNow(Request $request, Product $product)
    {
        if (!$product->is_active) {
            return back()->with('error', 'Product is not available.');
        }

        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        // Add or update product in cart
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'quantity' => $quantity,
            ];
        }

        // Check stock availability
        if ($cart[$product->id]['quantity'] > $product->stock) {
            return back()->with('error', 'Insufficient stock available.');
        }

        session()->put('cart', $cart);

        return redirect()->route('checkout.index')->with('success', 'Product added! Proceed to checkout.');
    }

    /**
     * Clear the cart.
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }
}
