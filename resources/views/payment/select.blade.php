@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Select Payment Method</h1>
            <p class="text-gray-600">Order #{{ $order->id }}</p>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h2>
            <div class="space-y-2 mb-6">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="font-semibold">₦{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Shipping:</span>
                    <span class="font-semibold">₦{{ number_format($order->shipping, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tax:</span>
                    <span class="font-semibold">₦{{ number_format($order->tax, 2) }}</span>
                </div>
                <hr class="my-4">
                <div class="flex justify-between">
                    <span class="text-lg font-bold text-gray-900">Total:</span>
                    <span class="text-lg font-bold text-green-600">₦{{ number_format($order->total, 2) }}</span>
                </div>
            </div>

            <!-- Delivery Address -->
            <div class="mt-6 pt-6 border-t">
                <h3 class="font-semibold text-gray-900 mb-2">Delivery Address</h3>
                <p class="text-gray-600">
                    {{ $order->shipping_address }}<br>
                    {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}<br>
                    {{ $order->shipping_country }}
                </p>
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="space-y-4">
            @foreach($paymentMethods as $method => $label)
                <form action="{{ route('payment.process', $order) }}" method="POST" class="block">
                    @csrf
                    <input type="hidden" name="payment_method" value="{{ $method }}">
                    <button type="submit" class="w-full bg-white border-2 border-gray-200 rounded-lg p-6 hover:border-blue-500 hover:bg-blue-50 transition text-left group">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-6 h-6 border-2 border-gray-300 rounded-full group-hover:border-blue-500 flex items-center justify-center">
                                    @if($method === 'paystack')
                                        <span class="text-lg">💳</span>
                                    @else
                                        <span class="text-lg">💰</span>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $label }}</h3>
                                    @if($method === 'paystack')
                                        <p class="text-sm text-gray-600">Pay securely with card or bank transfer</p>
                                    @else
                                        <p class="text-sm text-gray-600">Pay when you receive your order</p>
                                    @endif
                                </div>
                            </div>
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </button>
                </form>
            @endforeach
        </div>

        <!-- Back Link -->
        <div class="mt-8 text-center">
            <a href="{{ route('checkout') }}" class="text-blue-600 hover:text-blue-700 font-semibold">← Change Delivery Address</a>
        </div>
    </div>
</div>
@endsection
