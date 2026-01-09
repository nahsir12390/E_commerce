@extends('layouts.app')

@section('title', 'Order Details - ' . $order->order_number)
@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <!-- Order Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Order #{{ $order->order_number }}</h1>
                    <p class="text-sm text-gray-600">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
                </div>
                <div class="flex space-x-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                        @elseif($order->status === 'shipped') bg-indigo-100 text-indigo-800
                        @elseif($order->status === 'delivered') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($order->payment_status === 'paid') bg-green-100 text-green-800
                        @elseif($order->payment_status === 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800 @endif">
                        Payment: {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="px-6 py-6">
            <!-- Order Status Progress Timeline -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-6">Order Progress</h2>
                <div class="flex items-center justify-between relative">
                    <!-- Progress Line Background -->
                    <div class="absolute top-5 left-0 right-0 h-1 bg-gray-200 rounded-full"></div>
                    <!-- Progress Line Filled -->
                    @php
                        $statuses = ['processing', 'packed', 'shipped', 'on_the_way', 'delivered'];
                        $currentIndex = array_search($order->status, $statuses);
                        if ($currentIndex === false) {
                            $currentIndex = -1;
                        }
                        $progressPercent = $currentIndex >= 0 ? ($currentIndex / (count($statuses) - 1)) * 100 : 0;
                    @endphp
                    <div class="absolute top-5 left-0 h-1 bg-green-500 rounded-full" style="width: {{ $progressPercent }}%"></div>

                    <!-- Status Circles -->
                    <div class="relative z-10 flex w-full justify-between">
                        @php
                            $statusIcons = [
                                'processing' => '🔄',
                                'packed' => '📦',
                                'shipped' => '🚚',
                                'on_the_way' => '🛣️',
                                'delivered' => '✅'
                            ];
                            $statusLabels = [
                                'processing' => 'Processing',
                                'packed' => 'Packed',
                                'shipped' => 'Shipped',
                                'on_the_way' => 'On The Way',
                                'delivered' => 'Delivered'
                            ];
                        @endphp

                        @foreach($statuses as $index => $status)
                            @php
                                $isCompleted = $currentIndex >= $index;
                                $isCurrent = $currentIndex === $index;
                            @endphp
                            <div class="flex flex-col items-center">
                                <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 mb-3
                                    @if($isCompleted)
                                        border-green-500 bg-green-50
                                    @else
                                        border-gray-300 bg-white
                                    @endif
                                    transition-all duration-300">
                                    <span class="text-lg">{{ $statusIcons[$status] }}</span>
                                </div>
                                <p class="text-xs font-medium text-gray-700 text-center whitespace-nowrap">
                                    {{ $statusLabels[$status] }}
                                </p>
                                @if($isCurrent)
                                    <p class="text-xs font-bold text-green-600 mt-1">CURRENT</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Items</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                            <div class="flex-shrink-0 w-16 h-16 bg-gray-200 rounded-md overflow-hidden">
                                @if($item->product->images && count($item->product->images) > 0)
                                    <img src="{{ asset('storage/' . $item->product->images[0]) }}"
                                         alt="{{ $item->product->name }}"
                                         class="w-full h-full object-center object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM4 7v10h16V7H4zm8 2l5 4H7l5-4z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-medium text-gray-900">
                                    <a href="{{ route('product.show', $item->product->slug) }}" class="hover:text-indigo-600">
                                        {{ $item->product->name }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-500">Quantity: {{ $item->quantity }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">₦{{ number_format($item->price * $item->quantity, 2) }}</p>
                                <p class="text-sm text-gray-500">₦{{ number_format($item->price, 2) }} each</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="border-t border-gray-200 pt-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h2>
                <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900">₦{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->tax > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax</span>
                            <span class="text-gray-900">₦{{ number_format($order->tax, 2) }}</span>
                        </div>
                    @endif
                    @if($order->shipping > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span class="text-gray-900">₦{{ number_format($order->shipping, 2) }}</span>
                        </div>
                    @endif
                    <div class="border-t border-gray-200 pt-2 flex justify-between text-base font-medium">
                        <span class="text-gray-900">Total</span>
                        <span class="text-gray-900">₦{{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Status Timeline -->
            <div class="border-t border-gray-200 pt-6 mt-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Status Timeline</h2>
                <div class="space-y-4">
                    @forelse($order->statusHistory()->orderBy('created_at', 'desc')->get() as $history)
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-8 w-8 rounded-full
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
                            <div class="ml-4 flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ ucfirst(str_replace('_', ' ', $history->new_status)) }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ $history->created_at->format('M d, Y g:i A') }}
                                    </p>
                                </div>
                                @if($history->old_status)
                                    <p class="text-xs text-gray-600 mt-1">
                                        Changed from: <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $history->old_status)) }}</span>
                                    </p>
                                @endif
                                @if($history->notes)
                                    <p class="text-sm text-gray-600 mt-1">{{ $history->notes }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 text-sm">No status history available yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Shipping Information -->
            @if($order->shipping_address)
                <div class="border-t border-gray-200 pt-6 mt-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Shipping Information</h2>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="text-sm text-gray-600">
                            <p><strong>{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</strong></p>
                            <p>{{ $order->shipping_address }}</p>
                            <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}</p>
                            <p>{{ $order->shipping_country }}</p>
                            @if($order->shipping_phone)
                                <p>Phone: {{ $order->shipping_phone }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="border-t border-gray-200 pt-6 mt-6">
                <div class="flex justify-between items-center">
                    <a href="{{ route('my.orders') }}"
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Back to Orders
                    </a>

                    <div class="flex space-x-3">
                        @if($order->status === 'delivered')
                            <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                Leave Review
                            </button>
                        @endif
                        <button onclick="window.print()"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Print Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection