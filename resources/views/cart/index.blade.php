<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Shopping Cart - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $currencyService = new \App\Services\CurrencyService();
        $currencies = $currencyService->getCurrencies();
        $currentCurrency = $currency ?? 'USD';
    @endphp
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
                    <a href="{{ route('wishlist.index') }}" class="relative p-2 text-gray-600 hover:text-gray-900 transition-colors group">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span class="hidden sm:inline ml-1">Wishlist</span>
                    </a>
                    <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Continue Shopping</a>
                    @auth
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="text-sm font-medium text-gray-700 hidden sm:block">{{ Auth::user()->name }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Logout</button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-sm font-medium rounded-lg hover:shadow-lg transform hover:scale-105 transition-all">
                                Register
                            </a>
                        </div>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <div class="mb-8">
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-3">
                Shopping <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Cart</span>
            </h1>
            <p class="text-lg text-gray-600">Review your items and proceed to checkout</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-lg" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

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

        @if(count($cartItems) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                        <div class="divide-y divide-gray-200">
                            @foreach($cartItems as $productId => $item)
                                <div class="p-6 flex flex-col sm:flex-row gap-4 hover:bg-gray-50 transition-colors">
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('products.show', $item['product']) }}">
                                            @if($item['product']->image)
                                                <img src="{{ asset('storage/' . $item['product']->image) }}" 
                                                     alt="{{ $item['product']->name }}" 
                                                     class="w-24 h-24 sm:w-32 sm:h-32 object-cover rounded-xl shadow-md hover:shadow-lg transition-shadow">
                                            @else
                                                <div class="w-24 h-24 sm:w-32 sm:h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center shadow-md">
                                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                        </a>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-bold text-gray-900 mb-1">
                                            <a href="{{ route('products.show', $item['product']) }}" class="hover:text-blue-600 transition-colors">
                                                {{ $item['product']->name }}
                                            </a>
                                        </h3>
                                        <p class="text-sm text-gray-500 mb-2">{{ $item['product']->category->name }}</p>
                                        <p class="text-xl font-extrabold bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent mb-1">
                                            {{ $currencyService->format($item['subtotal'], $currentCurrency) }}
                                        </p>
                                        <p class="text-sm text-gray-500">{{ $currencyService->format($item['product']->price, $currentCurrency) }} each</p>
                                    </div>
                                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                                        <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            <input type="number" 
                                                   name="quantity" 
                                                   value="{{ $item['quantity'] }}" 
                                                   min="1" 
                                                   max="{{ $item['product']->stock }}"
                                                   class="w-20 px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                                Update
                                            </button>
                                        </form>
                                        <form action="{{ route('cart.remove', $item['product']) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 text-sm font-medium rounded-lg transition-colors">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-6 lg:p-8 border border-gray-100 sticky top-24 space-y-6">
                        <h2 class="text-xl font-semibold text-gray-900">Order Summary</h2>
                        
                        <!-- Currency Selector -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Currency</label>
                            <select id="currency-selector" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                @foreach($currencies as $code => $info)
                                    <option value="{{ $code }}" {{ $currentCurrency === $code ? 'selected' : '' }}>
                                        {{ $code }} - {{ $info['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Coupon Code -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Promo Code</label>
                            <div id="coupon-section" class="space-y-2">
                                @if(session('applied_coupon'))
                                    <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-md">
                                        <div>
                                            <p class="text-sm font-semibold text-green-800">{{ session('applied_coupon')['code'] }}</p>
                                            <p class="text-xs text-green-600">Applied</p>
                                        </div>
                                        <button type="button" onclick="removeCoupon()" class="text-red-600 hover:text-red-700 text-sm">Remove</button>
                                    </div>
                                @else
                                    <div class="flex gap-2">
                                        <input type="text" id="coupon-code" placeholder="Enter code" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                        <button type="button" onclick="applyCoupon()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-medium">Apply</button>
                                    </div>
                                @endif
                                <p id="coupon-message" class="text-xs"></p>
                            </div>
                        </div>

                        <!-- Order Totals -->
                        <div class="space-y-3">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>{{ $currencyService->format($subtotal, $currentCurrency) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Tax</span>
                                <span>{{ $currencyService->format($tax ?? 0, $currentCurrency) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span>{{ $currencyService->format($shipping ?? 0, $currentCurrency) }}</span>
                            </div>
                            @if(($discount ?? 0) > 0)
                                <div class="flex justify-between text-green-600">
                                    <span>Discount</span>
                                    <span>-{{ $currencyService->format($discount, $currentCurrency) }}</span>
                                </div>
                            @endif
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex justify-between text-lg font-bold text-gray-900">
                                    <span>Grand Total</span>
                                    <span class="text-blue-600">{{ $currencyService->format($total, $currentCurrency) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Delivery Estimate -->
                        @if(isset($estimatedDelivery))
                            <div class="p-3 bg-blue-50 border border-blue-200 rounded-md">
                                <p class="text-sm text-blue-800">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Estimated Delivery: {{ $estimatedDelivery }}
                                </p>
                            </div>
                        @endif

                        <a href="{{ route('checkout.index') }}" class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-xl text-center transition-all transform hover:scale-105 hover:shadow-xl flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Proceed to Checkout
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST" class="mt-4">
                            @csrf
                            <button type="submit" class="w-full text-gray-600 hover:text-gray-900 text-sm font-medium py-2 px-4 rounded-lg hover:bg-gray-100 transition-colors">
                                Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-12 text-center border border-gray-100">
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Your cart is empty</h3>
                <p class="text-gray-600 mb-6">Start shopping to add items to your cart.</p>
                <div class="mt-6">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:shadow-lg transform hover:scale-105 transition-all">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Continue Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script>
        // Currency selector
        document.getElementById('currency-selector')?.addEventListener('change', function() {
            const currency = this.value;
            fetch('{{ route("currency.set") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ currency: currency })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });

        // Apply coupon
        function applyCoupon() {
            const code = document.getElementById('coupon-code').value.trim();
            if (!code) {
                document.getElementById('coupon-message').textContent = 'Please enter a coupon code';
                document.getElementById('coupon-message').className = 'text-xs text-red-600';
                return;
            }

            fetch('{{ route("coupons.apply") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ code: code })
            })
            .then(response => response.json())
            .then(data => {
                const messageEl = document.getElementById('coupon-message');
                if (data.success) {
                    messageEl.textContent = data.message;
                    messageEl.className = 'text-xs text-green-600';
                    setTimeout(() => location.reload(), 1000);
                } else {
                    messageEl.textContent = data.message;
                    messageEl.className = 'text-xs text-red-600';
                }
            });
        }

        // Remove coupon
        function removeCoupon() {
            fetch('{{ route("coupons.remove") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }

        // Enter key for coupon
        document.getElementById('coupon-code')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyCoupon();
            }
        });
    </script>
</body>
</html>


