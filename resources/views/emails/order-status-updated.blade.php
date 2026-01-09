<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #2563eb; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background-color: #f9fafb; padding: 20px; }
        .status-box {
            background-color: white;
            border-left: 4px solid #2563eb;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        .status-label { font-size: 12px; color: #666; text-transform: uppercase; font-weight: bold; }
        .status-old { 
            display: inline-block; 
            background-color: #f3f4f6; 
            color: #666; 
            padding: 8px 16px; 
            border-radius: 4px; 
            margin: 10px 5px;
            font-weight: bold;
        }
        .status-arrow { 
            display: inline-block; 
            font-size: 20px; 
            margin: 0 10px;
            color: #2563eb;
        }
        .status-new { 
            display: inline-block; 
            background-color: #dbeafe; 
            color: #1e40af; 
            padding: 8px 16px; 
            border-radius: 4px; 
            margin: 10px 5px;
            font-weight: bold;
        }
        .order-details { background-color: white; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e5e7eb; }
        .detail-row:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #666; }
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        .timeline-item {
            display: flex;
            margin-bottom: 15px;
            position: relative;
        }
        .timeline-marker {
            width: 30px;
            height: 30px;
            background-color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            flex-shrink: 0;
            margin-right: 15px;
        }
        .timeline-item.completed .timeline-marker {
            background-color: #16a34a;
        }
        .timeline-content { flex: 1; }
        .timeline-status { font-weight: bold; color: #1f2937; }
        .timeline-time { font-size: 12px; color: #999; }
        .footer { background-color: #f3f4f6; padding: 15px; text-align: center; font-size: 12px; color: #666; border-radius: 0 0 5px 5px; }
        .button { 
            display: inline-block; 
            background-color: #2563eb; 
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
            <h1>📦 Order Status Updated</h1>
            <p>Order #{{ $order->order_number }}</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p>Hi {{ $order->shipping_first_name }},</p>
            <p>Great news! Your order status has been updated. See the details below.</p>

            <!-- Status Update -->
            <div class="status-box">
                <div class="status-label">Status Changed From:</div>
                <div style="margin-top: 10px;">
                    <span class="status-old">{{ ucfirst($previousStatus) }}</span>
                    <span class="status-arrow">→</span>
                    <span class="status-new">{{ ucfirst($newStatus) }}</span>
                </div>
            </div>

            <!-- Status Description -->
            <div class="order-details">
                <h3 style="margin-top: 0; color: #1f2937;">What This Means</h3>
                @switch($newStatus)
                    @case('processing')
                        <p>✓ Your order has been confirmed and is being prepared for shipment.</p>
                        <p>You'll receive another update once your items ship.</p>
                        @break
                    @case('completed')
                        <p>✓ Your order has been completed and shipped!</p>
                        <p>Your tracking code is: <strong style="color: #2563eb;">{{ $order->tracking_number }}</strong></p>
                        @break
                    @case('cancelled')
                        <p>Your order has been cancelled.</p>
                        <p>If you have questions, please contact our support team.</p>
                        @break
                    @case('failed')
                        <p>Unfortunately, there was an issue with your order.</p>
                        <p>Please contact support for assistance.</p>
                        @break
                    @default
                        <p>Your order status has been updated.</p>
                @endswitch
            </div>

            <!-- Order Summary -->
            <div class="section">
                <h2 style="color: #1f2937; margin: 20px 0 15px 0;">Order Details</h2>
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
                        <span class="label">Current Status:</span>
                        <span style="font-weight: bold;">{{ ucfirst($newStatus) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Total Amount:</span>
                        <span style="font-weight: bold; color: #2563eb;">₦{{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Next Steps -->
            @if($newStatus === 'processing')
            <div class="order-details" style="background-color: #f0fdf4; border-left: 4px solid #16a34a;">
                <h3 style="margin-top: 0; color: #15803d;">📋 What's Next?</h3>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Your items are being packed carefully</li>
                    <li>You'll receive a shipping notification soon</li>
                    <li>Use your tracking code to follow your package</li>
                </ul>
            </div>
            @elseif($newStatus === 'completed')
            <div class="order-details" style="background-color: #f0fdf4; border-left: 4px solid #16a34a;">
                <h3 style="margin-top: 0; color: #15803d;">🎉 Order Shipped!</h3>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Your order is on its way</li>
                    <li>Track your package using: <strong>{{ $order->tracking_number }}</strong></li>
                    <li>Estimated delivery: Check your shipping details for timeline</li>
                </ul>
            </div>
            @endif

            <!-- CTA -->
            <p style="text-align: center; margin-top: 30px;">
                <a href="{{ route('my-orders.show', $order) }}" class="button">View Full Order Details</a>
            </p>

            <!-- Contact Info -->
            <div class="order-details" style="margin-top: 30px; text-align: center; background-color: #f9fafb;">
                <p style="margin: 0;">Have questions? We're here to help!</p>
                <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">
                    Tracking Code: <strong>{{ $order->tracking_number }}</strong>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an automated notification. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
