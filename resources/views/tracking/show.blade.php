@extends('layouts.app')

@section('title', 'Order Tracking - ' . $order->order_number)

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <a href="{{ route('tracking.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 mb-6 font-medium">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Search
        </a>

        <!-- Order Header -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
            <div class="px-6 py-8 sm:px-8 sm:py-10 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Order {{ $order->order_number }}</h1>
                        <p class="text-indigo-100">Placed on {{ $order->created_at->format('F d, Y') }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-4xl font-bold">₦{{ number_format($order->total, 2) }}</div>
                        <p class="text-indigo-100 text-sm mt-1">Total Amount</p>
                    </div>
                </div>

                <!-- Status Badge -->
                <div class="flex items-center space-x-2 pt-4 border-t border-indigo-400">
                    @php
                        $statusColors = [
                            'pending' => 'bg-gray-100 text-gray-800',
                            'processing' => 'bg-blue-100 text-blue-800',
                            'packed' => 'bg-indigo-100 text-indigo-800',
                            'shipped' => 'bg-purple-100 text-purple-800',
                            'on_the_way' => 'bg-orange-100 text-orange-800',
                            'delivered' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            'failed' => 'bg-red-100 text-red-800',
                            'paid' => 'bg-green-100 text-green-800',
                        ];
                        $status = $order->status;
                        $colors = $statusColors[$status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="inline-block px-4 py-2 rounded-full {{ $colors }} font-semibold">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>
            </div>

            <!-- Order Info Grid -->
            <div class="px-6 py-8 sm:px-8 grid grid-cols-1 md:grid-cols-3 gap-8 border-b border-gray-200">
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2">Customer</h3>
                    <p class="text-lg font-semibold text-gray-900">{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</p>
                    <p class="text-gray-600">{{ $order->shipping_email }}</p>
                    @if($order->shipping_phone)
                        <p class="text-gray-600">{{ $order->shipping_phone }}</p>
                    @endif
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2">Tracking Number</h3>
                    @if($order->tracking_number)
                        <p class="text-lg font-mono font-bold text-indigo-600">{{ $order->tracking_number }}</p>
                        @if($order->shipping_carrier)
                            <p class="text-gray-600">{{ $order->shipping_carrier }}</p>
                        @endif
                    @else
                        <p class="text-gray-500 italic">Not yet assigned</p>
                    @endif
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2">Payment Status</h3>
                    @php
                        $paymentStatusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'paid' => 'bg-green-100 text-green-800',
                            'failed' => 'bg-red-100 text-red-800',
                            'refunded' => 'bg-blue-100 text-blue-800',
                        ];
                        $paymentColors = $paymentStatusColors[$order->payment_status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="inline-block px-3 py-1 rounded-full {{ $paymentColors }} font-semibold text-sm">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Status Timeline -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
            <div class="px-6 py-8 sm:px-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Delivery Progress</h2>

                @php
                    $statuses = [
                        'processing' => ['label' => 'Processing', 'icon' => '🔄'],
                        'packed' => ['label' => 'Packed', 'icon' => '📦'],
                        'shipped' => ['label' => 'Shipped', 'icon' => '🚚'],
                        'on_the_way' => ['label' => 'On The Way', 'icon' => '🛣️'],
                        'delivered' => ['label' => 'Delivered', 'icon' => '✅'],
                    ];
                    $statusOrder = array_keys($statuses);
                    $currentIndex = array_search($order->status, $statusOrder);
                @endphp

                <!-- Progress Bar -->
                <div class="mb-12">
                    <div class="flex justify-between mb-4">
                        @foreach($statusOrder as $i => $status)
                            <div class="text-center flex-1">
                                @php
                                    $isCompleted = $i <= $currentIndex;
                                    $isCurrent = $i === $currentIndex;
                                @endphp
                                <div class="flex justify-center mb-3">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-xl {{ $isCompleted ? 'bg-indigo-500 text-white' : 'bg-gray-200 text-gray-400' }}">
                                        {{ $statuses[$status]['icon'] }}
                                    </div>
                                </div>
                                <p class="font-semibold {{ $isCompleted ? 'text-gray-900' : 'text-gray-500' }}">
                                    {{ $statuses[$status]['label'] }}
                                </p>
                                @php
                                    $statusHistory = $order->statusHistory()->where('new_status', $status)->latest()->first();
                                @endphp
                                @if($statusHistory)
                                    <p class="text-xs text-gray-600 mt-1">
                                        {{ $statusHistory->created_at->format('M d') }}
                                    </p>
                                @endif
                            </div>
                            @if($i < count($statusOrder) - 1)
                                <div class="flex items-center px-2 mt-6">
                                    <div class="flex-1 h-1 {{ $i < $currentIndex ? 'bg-indigo-500' : 'bg-gray-300' }}"></div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Detailed Timeline -->
                <div class="space-y-4 border-t border-gray-200 pt-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Timeline Details</h3>
                    
                    @forelse($order->statusHistory()->orderBy('created_at', 'desc')->get() as $history)
                        <div class="flex items-start pb-6 border-b border-gray-200 last:border-b-0">
                            <div class="flex-shrink-0 mr-4">
                                <div class="flex items-center justify-center h-10 w-10 rounded-full
                                    @if($history->new_status === 'delivered') bg-green-100
                                    @elseif($history->new_status === 'cancelled' || $history->new_status === 'failed') bg-red-100
                                    @elseif($history->new_status === 'shipped' || $history->new_status === 'on_the_way') bg-blue-100
                                    @else bg-yellow-100 @endif">
                                    @if($history->new_status === 'delivered')
                                        <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($history->new_status === 'cancelled' || $history->new_status === 'failed')
                                        <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <svg class="h-5 w-5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-baseline">
                                    <p class="font-semibold text-gray-900">
                                        {{ ucfirst(str_replace('_', ' ', $history->new_status)) }}
                                    </p>
                                    <p class="text-sm text-gray-600 ml-3">
                                        {{ $history->created_at->format('F d, Y g:i A') }}
                                    </p>
                                </div>
                                @if($history->old_status)
                                    <p class="text-sm text-gray-600 mt-1">
                                        Status changed from: <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $history->old_status)) }}</span>
                                    </p>
                                @endif
                                @if($history->notes)
                                    <div class="bg-blue-50 border-l-4 border-blue-400 p-3 mt-3 rounded">
                                        <p class="text-sm text-blue-800">{{ $history->notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 text-center py-8">No status history yet. Your order will be updated soon.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
            <div class="px-6 py-8 sm:px-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Items</h2>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Product</th>
                                <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">Quantity</th>
                                <th class="px-4 py-3 text-right text-sm font-semibold text-gray-900">Price</th>
                                <th class="px-4 py-3 text-right text-sm font-semibold text-gray-900">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($order->items as $item)
                                <tr>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center space-x-3">
                                            @if($item->product && $item->product->featured_image)
                                                <img src="{{ asset('storage/' . $item->product->featured_image) }}" alt="{{ $item->product->name }}" class="h-10 w-10 rounded object-cover">
                                            @else
                                                <div class="h-10 w-10 rounded bg-gray-200"></div>
                                            @endif
                                            <div>
                                                <p class="font-semibold text-gray-900">
                                                    @if($item->product)
                                                        <a href="{{ route('product.show', $item->product->slug) }}" class="text-indigo-600 hover:text-indigo-700">
                                                            {{ $item->product->name }}
                                                        </a>
                                                    @else
                                                        {{ $item->product_name }}
                                                    @endif
                                                </p>
                                                <p class="text-sm text-gray-600">SKU: {{ $item->product_sku ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-center text-gray-900">{{ $item->quantity }}</td>
                                    <td class="px-4 py-4 text-right text-gray-900">₦{{ number_format($item->price, 2) }}</td>
                                    <td class="px-4 py-4 text-right font-semibold text-gray-900">₦{{ number_format($item->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-600">No items in this order</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
            <div class="px-6 py-8 sm:px-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Summary</h2>

                <div class="max-w-sm ml-auto space-y-3">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal:</span>
                        <span class="font-medium">₦{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->tax > 0)
                        <div class="flex justify-between text-gray-700">
                            <span>Tax:</span>
                            <span class="font-medium">₦{{ number_format($order->tax, 2) }}</span>
                        </div>
                    @endif
                    @if($order->shipping > 0)
                        <div class="flex justify-between text-gray-700">
                            <span>Shipping:</span>
                            <span class="font-medium">₦{{ number_format($order->shipping, 2) }}</span>
                        </div>
                    @endif
                    <div class="border-t border-gray-200 pt-3 flex justify-between text-lg font-bold">
                        <span>Total:</span>
                        <span class="text-indigo-600">₦{{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
            <div class="px-6 py-8 sm:px-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Shipping Address</h2>

                <div class="bg-gray-50 rounded-lg p-6">
                    <p class="font-semibold text-gray-900 mb-2">
                        {{ $order->shipping_first_name }} {{ $order->shipping_last_name }}
                    </p>
                    <p class="text-gray-700">{{ $order->shipping_address }}</p>
                    <p class="text-gray-700">
                        {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}
                    </p>
                    <p class="text-gray-700">{{ $order->shipping_country }}</p>
                    @if($order->shipping_phone)
                        <p class="text-gray-700 mt-3">Phone: {{ $order->shipping_phone }}</p>
                    @endif
                    @if($order->shipping_email)
                        <p class="text-gray-700">Email: {{ $order->shipping_email }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="bg-indigo-50 rounded-lg p-8 text-center mb-6">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Need Help?</h3>
            <p class="text-gray-600 mb-4">Have questions about your order?</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-2 border border-indigo-600 rounded-lg text-indigo-600 font-semibold hover:bg-indigo-50 transition">
                Contact Our Support Team
            </a>
        </div>
    </div>
</div>
@endsection
