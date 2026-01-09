@extends('layouts.app')

@section('title', 'Track Your Order')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    <!-- Header -->
    <div class="bg-indigo-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">Track Your Order</h1>
            <p class="text-indigo-100 text-lg">Enter your order number and email to track your delivery</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Error Alert -->
        @if($errors->any() || session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-red-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="ml-3">
                        @if(session('error'))
                            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                        @else
                            @foreach($errors->all() as $error)
                                <p class="text-sm font-medium text-red-800">{{ $error }}</p>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Search Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-8 sm:px-8 sm:py-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Find Your Order</h2>

                <form action="{{ route('tracking.search') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Order Number Field -->
                    <div>
                        <label for="order_number" class="block text-sm font-medium text-gray-700 mb-2">
                            Order Number
                        </label>
                        <input
                            type="text"
                            id="order_number"
                            name="order_number"
                            placeholder="e.g., ORD-ABC123XYZ"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                            value="{{ old('order_number') }}"
                            required
                        >
                        @error('order_number')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-sm text-gray-500">You can find your order number in your confirmation email</p>
                    </div>

                    <!-- Email or Phone Field -->
                    <div>
                        <label for="email_or_phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address or Phone Number
                        </label>
                        <input
                            type="text"
                            id="email_or_phone"
                            name="email_or_phone"
                            placeholder="your@email.com or +234 800 000 0000"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                            value="{{ old('email_or_phone') }}"
                            required
                        >
                        @error('email_or_phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-sm text-gray-500">Use the email or phone from your order</p>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-indigo-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition"
                    >
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Track Order
                        </span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Info Section -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="ml-3 text-lg font-medium text-gray-900">Real-Time Tracking</h3>
                </div>
                <p class="text-gray-600">See your order status updated in real-time as it moves through our system.</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="ml-3 text-lg font-medium text-gray-900">Email Notifications</h3>
                </div>
                <p class="text-gray-600">Receive email updates whenever your order status changes.</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="ml-3 text-lg font-medium text-gray-900">Secure & Private</h3>
                </div>
                <p class="text-gray-600">Your order information is safe and verified using your email.</p>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="mt-12 bg-white rounded-lg shadow p-8">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Frequently Asked Questions</h3>
            <div class="space-y-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Where can I find my order number?</h4>
                    <p class="text-gray-600">Your order number starts with "ORD-" and was sent to you in your order confirmation email. You can also find it on your order receipt.</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">What information do I need to track my order?</h4>
                    <p class="text-gray-600">You'll need your order number (e.g., ORD-ABC123XYZ) and either the email address or phone number associated with your order.</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">How often is the tracking information updated?</h4>
                    <p class="text-gray-600">Status updates are provided in real-time. You'll also receive email notifications each time your order status changes.</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">What do the different order statuses mean?</h4>
                    <p class="text-gray-600">
                        <span class="block"><strong>Processing:</strong> Your order is being prepared</span>
                        <span class="block"><strong>Packed:</strong> Your items are packed and ready</span>
                        <span class="block"><strong>Shipped:</strong> Your package is on its way</span>
                        <span class="block"><strong>On The Way:</strong> Your delivery is in progress</span>
                        <span class="block"><strong>Delivered:</strong> Your order has arrived</span>
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">What if I can't find my order?</h4>
                    <p class="text-gray-600">Double-check that you've entered the correct order number and email/phone. If you still can't find it, please contact our support team for assistance.</p>
                </div>
            </div>
        </div>

        <!-- Support Section -->
        <div class="mt-12 bg-indigo-50 rounded-lg p-8 text-center">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Need Help?</h3>
            <p class="text-gray-600 mb-4">Can't find your order or need assistance?</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-2 border border-indigo-600 rounded-lg text-indigo-600 font-semibold hover:bg-indigo-50 transition">
                Contact Us
            </a>
        </div>
    </div>
</div>
@endsection
