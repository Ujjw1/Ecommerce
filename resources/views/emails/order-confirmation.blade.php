<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h1 style="color: #2563eb; margin: 0;">Order Confirmation</h1>
        <p style="margin: 10px 0 0 0; color: #666;">Thank you for your order!</p>
    </div>

    <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="color: #111827; margin-top: 0;">Order Details</h2>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; color: #6b7280;">Order Number:</td>
                <td style="padding: 8px 0; font-weight: bold; color: #111827;">{{ $order->order_number }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #6b7280;">Order Date:</td>
                <td style="padding: 8px 0; color: #111827;">{{ $order->created_at->format('F j, Y g:i A') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #6b7280;">Total Amount:</td>
                <td style="padding: 8px 0; font-weight: bold; color: #111827; font-size: 18px;">${{ number_format($order->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #6b7280;">Status:</td>
                <td style="padding: 8px 0; color: #111827;">{{ ucfirst($order->status) }}</td>
            </tr>
        </table>
    </div>

    <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="color: #111827; margin-top: 0;">Order Items</h2>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e5e7eb;">
                    <th style="text-align: left; padding: 10px 0; color: #6b7280; font-weight: 600;">Product</th>
                    <th style="text-align: center; padding: 10px 0; color: #6b7280; font-weight: 600;">Quantity</th>
                    <th style="text-align: right; padding: 10px 0; color: #6b7280; font-weight: 600;">Price</th>
                    <th style="text-align: right; padding: 10px 0; color: #6b7280; font-weight: 600;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 10px 0; color: #111827;">{{ $item->product->name }}</td>
                    <td style="text-align: center; padding: 10px 0; color: #111827;">{{ $item->quantity }}</td>
                    <td style="text-align: right; padding: 10px 0; color: #111827;">${{ number_format($item->price, 2) }}</td>
                    <td style="text-align: right; padding: 10px 0; color: #111827; font-weight: bold;">${{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="color: #111827; margin-top: 0;">Shipping Address</h2>
        <p style="color: #111827; margin: 0;">{{ $order->shipping_address }}</p>
        @if($order->phone)
            <p style="color: #6b7280; margin: 10px 0 0 0;">Phone: {{ $order->phone }}</p>
        @endif
    </div>

    @if($order->notes)
    <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="color: #111827; margin-top: 0;">Order Notes</h2>
        <p style="color: #111827; margin: 0;">{{ $order->notes }}</p>
    </div>
    @endif

    <div style="text-align: center; padding: 20px; color: #6b7280; font-size: 14px;">
        <p style="margin: 0;">If you have any questions about your order, please contact us.</p>
        <p style="margin: 10px 0 0 0;">Thank you for shopping with us!</p>
    </div>
</body>
</html>

