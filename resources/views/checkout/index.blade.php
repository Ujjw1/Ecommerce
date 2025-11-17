<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $currencyService = new \App\Services\CurrencyService();
        $currentCurrency = $currency ?? 'USD';
    @endphp
    <style>
        .payment-option {
            transition: all 0.3s ease;
        }
        .payment-option:hover {
            transform: translateY(-2px);
        }
        .payment-option input:checked + label {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- Modern Header -->
    <header class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('products.index') }}" class="flex items-center space-x-2 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center transform group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Shop</span>
                </a>
                <nav class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Cart</a>
                    <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Continue Shopping</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Checkout</h1>
            <p class="text-gray-600">Complete your order securely</p>
        </div>

        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-lg" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf

            <!-- Main Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Contact & Shipping Information -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-6 lg:p-8 border border-gray-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Contact & Shipping Information</h2>
                    </div>
                    <div class="space-y-5">
                        @guest
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @endguest
                        <div>
                            <label for="shipping_name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                            <input type="text" name="shipping_name" id="shipping_name" value="{{ old('shipping_name', Auth::user()->name ?? '') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            @error('shipping_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="shipping_address" class="block text-sm font-semibold text-gray-700 mb-2">Street Address</label>
                            <input type="text" name="shipping_address" id="shipping_address" value="{{ old('shipping_address') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            @error('shipping_address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="shipping_city" class="block text-sm font-semibold text-gray-700 mb-2">City</label>
                                <input type="text" name="shipping_city" id="shipping_city" value="{{ old('shipping_city') }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                @error('shipping_city')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="shipping_state" class="block text-sm font-semibold text-gray-700 mb-2">State/Province</label>
                                <input type="text" name="shipping_state" id="shipping_state" value="{{ old('shipping_state') }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                @error('shipping_state')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="shipping_postal_code" class="block text-sm font-semibold text-gray-700 mb-2">Postal Code</label>
                                <input type="text" name="shipping_postal_code" id="shipping_postal_code" value="{{ old('shipping_postal_code') }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                @error('shipping_postal_code')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="shipping_country" class="block text-sm font-semibold text-gray-700 mb-2">Country</label>
                                <input type="text" name="shipping_country" id="shipping_country" value="{{ old('shipping_country', 'Nepal') }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                @error('shipping_country')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Billing Address -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-6 lg:p-8 border border-gray-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Billing Address</h2>
                    </div>
                    <div class="mb-5">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" name="billing_same_as_shipping" value="1" checked
                                onchange="toggleBillingAddress(this.checked)"
                                class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2">
                            <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Same as shipping address</span>
                        </label>
                    </div>
                    <div id="billing-address-fields" class="space-y-5 hidden">
                        <div>
                            <label for="billing_name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                            <input type="text" name="billing_name" id="billing_name" value="{{ old('billing_name') }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label for="billing_address" class="block text-sm font-semibold text-gray-700 mb-2">Street Address</label>
                            <input type="text" name="billing_address" id="billing_address" value="{{ old('billing_address') }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="billing_city" class="block text-sm font-semibold text-gray-700 mb-2">City</label>
                                <input type="text" name="billing_city" id="billing_city" value="{{ old('billing_city') }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="billing_state" class="block text-sm font-semibold text-gray-700 mb-2">State/Province</label>
                                <input type="text" name="billing_state" id="billing_state" value="{{ old('billing_state') }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="billing_postal_code" class="block text-sm font-semibold text-gray-700 mb-2">Postal Code</label>
                                <input type="text" name="billing_postal_code" id="billing_postal_code" value="{{ old('billing_postal_code') }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="billing_country" class="block text-sm font-semibold text-gray-700 mb-2">Country</label>
                                <input type="text" name="billing_country" id="billing_country" value="{{ old('billing_country', 'Nepal') }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-6 lg:p-8 border border-gray-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Payment Method</h2>
                    </div>
                    <div class="space-y-4">
                        <!-- eSewa Payment Option -->
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="payment_esewa" value="esewa" checked
                                onchange="togglePaymentFields('esewa')"
                                class="hidden">
                            <label for="payment_esewa" class="flex items-center p-5 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-400 transition-all bg-white">
                                <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-lg flex items-center justify-center mr-4">
                                    <span class="text-white font-bold text-lg">e</span>
                                </div>
                                <div class="flex-1">
                                    <div class="font-bold text-gray-900">eSewa</div>
                                    <div class="text-sm text-gray-500">Pay securely with eSewa wallet</div>
                                </div>
                                <svg class="w-6 h-6 text-blue-600 hidden payment-check" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </label>
                        </div>

                        <!-- Card Payment Option -->
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="payment_card" value="card"
                                onchange="togglePaymentFields('card')"
                                class="hidden">
                            <label for="payment_card" class="flex items-center p-5 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-400 transition-all bg-white">
                                <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="font-bold text-gray-900">Credit/Debit Card</div>
                                    <div class="text-sm text-gray-500">Pay with Visa, Mastercard, or other cards</div>
                                </div>
                                <svg class="w-6 h-6 text-blue-600 hidden payment-check" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </label>
                        </div>
                        <div id="card-fields" class="ml-7 space-y-4 hidden">
                            <div>
                                <label for="card_number" class="block text-sm font-semibold text-gray-700 mb-2">Card Number</label>
                                <input type="text" name="card_number" id="card_number" placeholder="1234 5678 9012 3456"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="card_expiry" class="block text-sm font-semibold text-gray-700 mb-2">Expiry Date</label>
                                    <input type="text" name="card_expiry" id="card_expiry" placeholder="MM/YY"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>
                                <div>
                                    <label for="card_cvv" class="block text-sm font-semibold text-gray-700 mb-2">CVV</label>
                                    <input type="text" name="card_cvv" id="card_cvv" placeholder="123"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>
                            </div>
                        </div>

                        <!-- Cash on Delivery Option -->
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="payment_cod" value="cod"
                                onchange="togglePaymentFields('cod')"
                                class="hidden">
                            <label for="payment_cod" class="flex items-center p-5 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-400 transition-all bg-white">
                                <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-gray-500 to-gray-600 rounded-lg flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="font-bold text-gray-900">Cash on Delivery</div>
                                    <div class="text-sm text-gray-500">Pay when you receive your order</div>
                                </div>
                                <svg class="w-6 h-6 text-blue-600 hidden payment-check" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </label>
                        </div>
                        @error('payment_method')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-6 lg:p-8 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Order Notes (Optional)</h2>
                    <textarea name="notes" id="notes" rows="4" placeholder="Special instructions for your order..."
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-6 lg:p-8 border border-gray-100 sticky top-24">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Summary</h2>
                    <div class="space-y-4 mb-6">
                        @foreach($cartItems as $item)
                            <div class="flex items-start gap-3 pb-4 border-b border-gray-200">
                                @if($item['product']->image)
                                    <img src="{{ asset('storage/' . $item['product']->image) }}" 
                                         alt="{{ $item['product']->name }}" 
                                         class="w-16 h-16 object-cover rounded-lg">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-900 truncate">{{ $item['product']->name }}</h3>
                                    <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                    <p class="text-lg font-bold text-gray-900 mt-1">{{ $currencyService->format($item['subtotal'], $currentCurrency) }}</p>
                                </div>
                            </div>
                        @endforeach
                        <div class="space-y-3 pt-4">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span class="font-semibold">{{ $currencyService->format($subtotal, $currentCurrency) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Tax</span>
                                <span class="font-semibold">{{ $currencyService->format($tax ?? 0, $currentCurrency) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span class="font-semibold">{{ $currencyService->format($shipping ?? 0, $currentCurrency) }}</span>
                            </div>
                            @if(($discount ?? 0) > 0)
                                <div class="flex justify-between text-green-600">
                                    <span>Discount</span>
                                    <span class="font-semibold">-{{ $currencyService->format($discount, $currentCurrency) }}</span>
                                </div>
                            @endif
                            @if(isset($estimatedDelivery))
                                <div class="p-2 bg-blue-50 border border-blue-200 rounded-md">
                                    <p class="text-xs text-blue-800">
                                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Est. Delivery: {{ $estimatedDelivery }}
                                    </p>
                                </div>
                            @endif
                            <div class="flex justify-between text-2xl font-bold text-gray-900 pt-4 border-t-2 border-gray-200">
                                <span>Grand Total</span>
                                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">{{ $currencyService->format($total, $currentCurrency) }}</span>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-4 px-6 rounded-xl transition-all transform hover:scale-105 hover:shadow-xl flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Place Order</span>
                    </button>
                    <a href="{{ route('cart.index') }}" class="block text-center text-gray-600 hover:text-gray-900 text-sm font-medium mt-4 transition-colors">
                        ← Return to Cart
                    </a>
                </div>
            </div>
        </form>
    </div>

    <script>
        function toggleBillingAddress(checked) {
            const fields = document.getElementById('billing-address-fields');
            if (checked) {
                fields.classList.add('hidden');
            } else {
                fields.classList.remove('hidden');
            }
        }

        function togglePaymentFields(method) {
            const cardFields = document.getElementById('card-fields');
            const paymentOptions = document.querySelectorAll('.payment-option');
            
            // Hide/show card fields
            if (method === 'card') {
                cardFields.classList.remove('hidden');
            } else {
                cardFields.classList.add('hidden');
            }
            
            // Update checkmarks
            paymentOptions.forEach(option => {
                const input = option.querySelector('input[type="radio"]');
                const check = option.querySelector('.payment-check');
                if (input.checked) {
                    check.classList.remove('hidden');
                    option.querySelector('label').classList.add('border-blue-500', 'bg-blue-50');
                } else {
                    check.classList.add('hidden');
                    option.querySelector('label').classList.remove('border-blue-500', 'bg-blue-50');
                }
            });
        }

        // Initialize payment method display
        document.addEventListener('DOMContentLoaded', function() {
            const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
            if (selectedPayment) {
                togglePaymentFields(selectedPayment.value);
            }
        });
    </script>
</body>
</html>

