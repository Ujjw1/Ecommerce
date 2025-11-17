<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Coupon;
use App\Notifications\NewOrderNotification;
use App\Services\EsewaService;
use App\Services\TaxShippingService;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    /**
     * Show the checkout form.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cartItems = [];
        $subtotal = 0;
        $currency = session()->get('currency', 'USD');
        $currencyService = new CurrencyService();

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product && $product->is_active) {
                $price = $currencyService->convert($product->price, 'USD', $currency);
                $itemTotal = $price * $item['quantity'];
                $subtotal += $itemTotal;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemTotal,
                ];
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
        $coupon = null;
        if ($appliedCoupon) {
            $coupon = Coupon::find($appliedCoupon['id']);
            if ($coupon) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $total = $subtotal + $tax + $shipping - $discount;

        return view('checkout.index', compact('cartItems', 'subtotal', 'tax', 'shipping', 'discount', 'total', 'currency', 'estimatedDelivery', 'coupon'));
    }

    /**
     * Process the checkout.
     */
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'email' => 'nullable|email|max:255',
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:255',
            'shipping_state' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'billing_same_as_shipping' => 'boolean',
            'billing_name' => 'nullable|string|max:255',
            'billing_address' => 'nullable|string|max:500',
            'billing_city' => 'nullable|string|max:255',
            'billing_state' => 'nullable|string|max:255',
            'billing_postal_code' => 'nullable|string|max:20',
            'billing_country' => 'nullable|string|max:255',
            'payment_method' => 'required|in:card,paypal,bank_transfer,esewa,cod',
            'card_number' => 'nullable|string|max:20',
            'card_expiry' => 'nullable|string|max:10',
            'card_cvv' => 'nullable|string|max:4',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Calculate totals
        $cartItems = [];
        $subtotal = 0;
        $currency = session()->get('currency', 'USD');
        $currencyService = new CurrencyService();
        $taxShippingService = new TaxShippingService();

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product && $product->is_active) {
                // Check stock
                if ($item['quantity'] > $product->stock) {
                    return back()->with('error', "Insufficient stock for {$product->name}.")->withInput();
                }
                $price = $currencyService->convert($product->price, 'USD', $currency);
                $itemTotal = $price * $item['quantity'];
                $subtotal += $itemTotal;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'subtotal' => $itemTotal,
                ];
            }
        }

        // Calculate tax and shipping
        $country = $validated['shipping_country'];
        $tax = $taxShippingService->calculateTax($subtotal, $country);
        $shipping = $taxShippingService->calculateShipping($subtotal, $country);
        $estimatedDelivery = $taxShippingService->estimateDelivery($country);

        // Apply coupon discount
        $appliedCoupon = session()->get('applied_coupon');
        $discount = 0;
        $couponId = null;
        if ($appliedCoupon) {
            $coupon = Coupon::find($appliedCoupon['id']);
            if ($coupon && $coupon->isValid($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
                $couponId = $coupon->id;
                $coupon->increment('used_count');
            }
        }

        $total = $subtotal + $tax + $shipping - $discount;

        // Store country and currency in session for future use
        session()->put('shipping_country', $country);

        // Format addresses
        $shippingAddress = implode(', ', [
            $validated['shipping_address'],
            $validated['shipping_city'],
            $validated['shipping_state'],
            $validated['shipping_postal_code'],
            $validated['shipping_country'],
        ]);

        $billingAddress = $validated['billing_same_as_shipping'] 
            ? $shippingAddress
            : implode(', ', [
                $validated['billing_address'],
                $validated['billing_city'],
                $validated['billing_state'],
                $validated['billing_postal_code'],
                $validated['billing_country'],
            ]);

        // Handle eSewa payment
        if ($validated['payment_method'] === 'esewa') {
            // Create order first (pending status)
            $order = Order::create([
                'user_id' => Auth::id() ?? null,
                'order_number' => Order::generateOrderNumber(),
                'total_amount' => $total,
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'shipping_amount' => $shipping,
                'discount_amount' => $discount,
                'coupon_id' => $couponId,
                'currency' => $currency,
                'estimated_delivery' => $estimatedDelivery,
                'status' => 'pending',
                'shipping_address' => $shippingAddress,
                'billing_address' => $billingAddress,
                'phone' => $validated['phone'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create order items (don't update stock yet - wait for payment confirmation)
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            // Store order ID in session for callback
            session()->put('pending_order_id', $order->id);
            session()->put('cart_backup', $cart); // Backup cart in case payment fails

            // Generate eSewa payment data
            $esewaService = new EsewaService();
            $successUrl = route('checkout.esewa.success');
            $failureUrl = route('checkout.esewa.failure');
            
            $paymentData = $esewaService->generatePaymentData(
                $order->order_number,
                $total,
                'Order #' . $order->order_number,
                $successUrl,
                $failureUrl
            );

            // Store payment data in session
            session()->put('esewa_payment_data', $paymentData);

            // Return view with eSewa form for auto-submit
            return view('checkout.esewa', [
                'paymentData' => $paymentData,
                'paymentUrl' => $esewaService->getPaymentUrl(),
                'order' => $order,
            ]);
        }

        // Handle Cash on Delivery or other payment methods
        // Create order
        $order = Order::create([
            'user_id' => Auth::id() ?? null,
            'order_number' => Order::generateOrderNumber(),
            'total_amount' => $total,
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'shipping_amount' => $shipping,
            'discount_amount' => $discount,
            'coupon_id' => $couponId,
            'currency' => $currency,
            'estimated_delivery' => $estimatedDelivery,
            'status' => $validated['payment_method'] === 'cod' ? 'pending' : 'processing',
            'shipping_address' => $shippingAddress,
            'billing_address' => $billingAddress,
            'phone' => $validated['phone'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create order items and update stock
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product']->id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],
            ]);

            // Update product stock
            $item['product']->decrement('stock', $item['quantity']);
        }

        // Reload order with relationships for email
        $order->load('orderItems.product', 'user');

        // Dispatch order confirmation email to customer immediately
        $email = Auth::check() ? Auth::user()->email : ($validated['email'] ?? null);
        if ($email) {
            try {
                Mail::to($email)->send(new OrderConfirmation($order));
            } catch (\Exception $e) {
                // Log error but don't fail the order
                \Log::error('Failed to send order confirmation email: ' . $e->getMessage());
            }
        }

        // Dispatch notification to all admin users
        try {
            $adminUsers = User::where('is_admin', true)->get();
            foreach ($adminUsers as $admin) {
                $admin->notify(new NewOrderNotification($order));
            }
        } catch (\Exception $e) {
            // Log error but don't fail the order
            \Log::error('Failed to send admin notification: ' . $e->getMessage());
        }

        // Clear cart and coupon
        session()->forget('cart');
        session()->forget('applied_coupon');

        return redirect()->route('checkout.success', $order)->with('success', 'Order placed successfully!');
    }

    /**
     * Show order success page.
     */
    public function success(Order $order)
    {
        $order->load('orderItems.product');
        return view('checkout.success', compact('order'));
    }

    /**
     * Handle eSewa payment success callback.
     */
    public function esewaSuccess(Request $request)
    {
        $esewaService = new EsewaService();
        $verification = $esewaService->verifyPayment($request->all());

        $orderId = session()->get('pending_order_id');
        $cartBackup = session()->get('cart_backup', []);

        if ($verification['success'] && $orderId) {
            $order = Order::find($orderId);
            
            if ($order) {
                // Update order status
                $order->update(['status' => 'processing']);

                // Update product stock
                foreach ($order->orderItems as $orderItem) {
                    $orderItem->product->decrement('stock', $orderItem->quantity);
                }

                // Reload order with relationships
                $order->load('orderItems.product', 'user');

                // Send confirmation email
                $email = $order->user ? $order->user->email : null;
                if ($email) {
                    try {
                        Mail::to($email)->send(new OrderConfirmation($order));
                    } catch (\Exception $e) {
                        \Log::error('Failed to send order confirmation email: ' . $e->getMessage());
                    }
                }

                // Notify admins
                try {
                    $adminUsers = User::where('is_admin', true)->get();
                    foreach ($adminUsers as $admin) {
                        $admin->notify(new NewOrderNotification($order));
                    }
                } catch (\Exception $e) {
                    \Log::error('Failed to send admin notification: ' . $e->getMessage());
                }

                // Clear session
                session()->forget('cart');
                session()->forget('pending_order_id');
                session()->forget('cart_backup');
                session()->forget('esewa_payment_data');

                return redirect()->route('checkout.success', $order)->with('success', 'Payment successful! Order placed.');
            }
        }

        // Payment failed - restore cart
        session()->put('cart', $cartBackup);
        session()->forget('pending_order_id');
        session()->forget('cart_backup');
        session()->forget('esewa_payment_data');

        return redirect()->route('checkout.index')->with('error', 'Payment verification failed. Please try again.');
    }

    /**
     * Handle eSewa payment failure callback.
     */
    public function esewaFailure(Request $request)
    {
        $orderId = session()->get('pending_order_id');
        $cartBackup = session()->get('cart_backup', []);

        if ($orderId) {
            $order = Order::find($orderId);
            if ($order) {
                $order->update(['status' => 'cancelled']);
            }
        }

        // Restore cart
        session()->put('cart', $cartBackup);
        session()->forget('pending_order_id');
        session()->forget('cart_backup');
        session()->forget('esewa_payment_data');

        return redirect()->route('checkout.index')->with('error', 'Payment was cancelled or failed. Please try again.');
    }
}
