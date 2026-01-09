<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #dc2626; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background-color: #f9fafb; padding: 20px; }
        .section { margin-bottom: 20px; border-left: 4px solid #dc2626; padding-left: 15px; }
        .tracking-code { 
            background-color: white; 
            border: 2px solid #2563eb; 
            padding: 15px; 
            text-align: center; 
            border-radius: 5px;
            margin: 15px 0;
        }
        .tracking-number { 
            font-size: 24px; 
            font-weight: bold; 
            color: #2563eb; 
            font-family: monospace;
        }
        .order-details { background-color: white; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e5e7eb; }
        .detail-row:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #666; }
        .footer { background-color: #f3f4f6; padding: 15px; text-align: center; font-size: 12px; color: #666; border-radius: 0 0 5px 5px; }
        .button { 
            display: inline-block; 
            background-color: #dc2626; 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Order Confirmed! ✓</h1>
            <p>Thank you for your purchase</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Greeting -->
            <p>Hello {{ $order->shipping_first_name }},</p>
            <p>Your order has been confirmed and is being processed. Below are your order details.</p>

            <!-- Tracking Code -->
            <div class="section">
                <h2 style="color: #1f2937; margin-top: 0;">Your Tracking Code</h2>
                <p>Use this code to track your order:</p>
                <div class="tracking-code">
                    <div class="tracking-number">{{ $order->tracking_number }}</div>
                    <p style="margin: 10px 0 0 0; font-size: 12px; color: #666;">Keep this code for your records</p>
                </div>
            </div>

            <!-- Order Details -->
            <div class="section">
                <h2 style="color: #1f2937; margin-top: 0;">Order Details</h2>
                <div class="order-details">
                    <div class="detail-row">
                        <span class="label">Order Number:</span>
                        <span>{{ $order->order_number }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Order Date:</span>
                        <span>{{ $order->created_at->format('F d, Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Payment Method:</span>
                        <span>
                            @if($order->payment_method === 'paystack')
                                Paystack
                            @elseif($order->payment_method === 'cash_on_delivery')
                                Cash on Delivery
                            @else
                                {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                            @endif
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Payment Status:</span>
                        <span>{{ ucfirst($order->payment_status) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Order Status:</span>
                        <span>{{ ucfirst($order->status) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Total Amount:</span>
                        <span style="font-weight: bold; color: #dc2626;">₦{{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="section">
                <h2 style="color: #1f2937; margin-top: 0;">Shipping Address</h2>
                <div class="order-details">
                    <p>
                        <strong>{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</strong><br>
                        {{ $order->shipping_address }}<br>
                        {{ $order->shipping_city }}, {{ $order->shipping_state }}<br>
                        {{ $order->shipping_country }} - {{ $order->shipping_postal_code }}<br>
                        <strong>Phone:</strong> {{ $order->shipping_phone }}<br>
                        <strong>Email:</strong> {{ $order->shipping_email }}
                    </p>
                </div>
            </div>

            <!-- Order Items -->
            @if($order->orderItems && count($order->orderItems) > 0)
            <div class="section">
                <h2 style="color: #1f2937; margin-top: 0;">Order Items</h2>
                <div class="order-details">
                    <table style="width: 100%;">
                        <tr style="border-bottom: 2px solid #dc2626;">
                            <th style="text-align: left; padding: 8px;">Product</th>
                            <th style="text-align: center; padding: 8px;">Qty</th>
                            <th style="text-align: right; padding: 8px;">Price</th>
                            <th style="text-align: right; padding: 8px;">Total</th>
                        </tr>
                        @foreach($order->orderItems as $item)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 8px;">{{ $item->product_name }}</td>
                            <td style="text-align: center; padding: 8px;">{{ $item->quantity }}</td>
                            <td style="text-align: right; padding: 8px;">₦{{ number_format($item->price, 2) }}</td>
                            <td style="text-align: right; padding: 8px;">₦{{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" style="text-align: right; padding: 8px; font-weight: bold;">Subtotal:</td>
                            <td style="text-align: right; padding: 8px;">₦{{ number_format($order->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-align: right; padding: 8px; font-weight: bold;">Tax:</td>
                            <td style="text-align: right; padding: 8px;">₦{{ number_format($order->tax, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-align: right; padding: 8px; font-weight: bold;">Shipping:</td>
                            <td style="text-align: right; padding: 8px;">₦{{ number_format($order->shipping, 2) }}</td>
                        </tr>
                        <tr style="background-color: #f0f0f0; font-size: 16px;">
                            <td colspan="3" style="text-align: right; padding: 10px; font-weight: bold;">TOTAL:</td>
                            <td style="text-align: right; padding: 10px; font-weight: bold; color: #dc2626;">₦{{ number_format($order->total, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            @endif

            <!-- Call to Action -->
            <div class="section">
                <p>Next steps:</p>
                <ul style="margin: 10px 0;">
                    <li>Keep your tracking code safe for reference</li>
                    <li>We'll notify you when your order ships</li>
                    <li>You can track your order status anytime</li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>If you have any questions, please don't hesitate to contact us.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
