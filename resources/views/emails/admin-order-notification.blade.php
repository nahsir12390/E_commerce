<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #1f2937; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background-color: #f9fafb; padding: 20px; }
        .section { margin-bottom: 20px; padding-left: 15px; }
        .alert { background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .order-details { background-color: white; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e5e7eb; }
        .detail-row:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #666; }
        .footer { background-color: #f3f4f6; padding: 15px; text-align: center; font-size: 12px; color: #666; border-radius: 0 0 5px 5px; }
        .button { 
            display: inline-block; 
            background-color: #1f2937; 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
            margin-top: 10px;
        }
        table { width: 100%; }
        th { background-color: #f3f4f6; text-align: left; padding: 8px; font-weight: bold; border-bottom: 2px solid #1f2937; }
        td { padding: 8px; border-bottom: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📦 New Order Received</h1>
            <p>Order #{{ $order->order_number }}</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p>A new order has been placed and requires your attention.</p>

            <!-- Alert -->
            <div class="alert">
                <strong>⚠️ Action Required:</strong> Please review this order and prepare it for shipment.
            </div>

            <!-- Order Summary -->
            <div class="section">
                <h2 style="color: #1f2937; margin-top: 0;">Order Summary</h2>
                <div class="order-details">
                    <div class="detail-row">
                        <span class="label">Order Number:</span>
                        <span>{{ $order->order_number }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Tracking Code:</span>
                        <span style="font-weight: bold; color: #2563eb;">{{ $order->tracking_number }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Order Date:</span>
                        <span>{{ $order->created_at->format('F d, Y H:i A') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Payment Method:</span>
                        <span>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Payment Status:</span>
                        <span style="font-weight: bold; color: {{ $order->payment_status === 'paid' ? '#16a34a' : '#dc2626' }};">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Order Status:</span>
                        <span style="font-weight: bold;">{{ ucfirst($order->status) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Total Amount:</span>
                        <span style="font-weight: bold; color: #1f2937;">₦{{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="section">
                <h2 style="color: #1f2937; margin-top: 0;">Customer Information</h2>
                <div class="order-details">
                    <p>
                        <strong>Name:</strong> {{ $order->shipping_first_name }} {{ $order->shipping_last_name }}<br>
                        <strong>Email:</strong> {{ $order->shipping_email }}<br>
                        <strong>Phone:</strong> {{ $order->shipping_phone }}
                    </p>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="section">
                <h2 style="color: #1f2937; margin-top: 0;">Shipping Address</h2>
                <div class="order-details">
                    <p>
                        {{ $order->shipping_first_name }} {{ $order->shipping_last_name }}<br>
                        {{ $order->shipping_address }}<br>
                        {{ $order->shipping_city }}, {{ $order->shipping_state }}<br>
                        {{ $order->shipping_country }} - {{ $order->shipping_postal_code }}
                    </p>
                </div>
            </div>

            <!-- Order Items -->
            @if($order->orderItems && count($order->orderItems) > 0)
            <div class="section">
                <h2 style="color: #1f2937; margin-top: 0;">Order Items</h2>
                <div class="order-details">
                    <table>
                        <tr>
                            <th>Product</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Price</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td style="text-align: center;">{{ $item->quantity }}</td>
                            <td style="text-align: right;">₦{{ number_format($item->price, 2) }}</td>
                            <td style="text-align: right;">₦{{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr style="background-color: #f3f4f6; font-weight: bold;">
                            <td colspan="3" style="text-align: right; border-bottom: none;">Subtotal + Tax + Shipping:</td>
                            <td style="text-align: right; border-bottom: none;">₦{{ number_format($order->total, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            @endif

            <!-- Next Steps -->
            <div class="section">
                <h2 style="color: #1f2937; margin-top: 0;">Next Steps</h2>
                <ol style="margin: 10px 0;">
                    <li>Review the order details above</li>
                    <li>Check inventory and prepare items for shipment</li>
                    <li>Process payment if not already paid</li>
                    <li>Update order status in the admin dashboard</li>
                    <li>Generate shipping label if needed</li>
                </ol>
            </div>

            <!-- CTA -->
            <p style="text-align: center; margin-top: 30px;">
                <a href="{{ route('admin.orders.index') }}" class="button">View in Admin Dashboard</a>
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an automated notification. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
