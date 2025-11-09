<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to eSewa - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 text-center">
        <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-white font-bold text-3xl">e</span>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Redirecting to eSewa</h2>
        <p class="text-gray-600 mb-6">Please wait while we redirect you to eSewa payment gateway...</p>
        <div class="flex justify-center mb-6">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
        </div>
        <p class="text-sm text-gray-500">Order #{{ $order->order_number }}</p>
        <p class="text-lg font-bold text-gray-900 mt-2">Total: ${{ number_format($order->total_amount, 2) }}</p>
    </div>

    <form id="esewa-form" action="{{ $paymentUrl }}" method="POST" style="display: none;">
        @foreach($paymentData as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
    </form>

    <script>
        // Auto-submit form after 2 seconds
        setTimeout(function() {
            document.getElementById('esewa-form').submit();
        }, 2000);
    </script>
</body>
</html>

