@extends('layouts.admin')

@section('title', 'Payment Settings')
@section('breadcrumb', 'Settings / Payment')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Payment Settings</h1>
            <p class="text-gray-600">Configure payment gateways and transaction settings</p>
        </div>
        <a href="{{ route('admin.settings.index') }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Settings
        </a>
    </div>

    <!-- Payment Form -->
    <div class="bg-white shadow-sm rounded-lg">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 p-6">
            @csrf
            @method('PUT')

            <!-- Payment Gateway Selection -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Gateway</h3>
                <div class="space-y-4">
                    <!-- Default Payment Gateway -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Default Payment Gateway *
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="relative border rounded-lg p-4 flex cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="default_payment_gateway" value="paystack" 
                                       {{ old('default_payment_gateway', \App\Helpers\SettingsHelper::get('default_payment_gateway', 'paystack')) == 'paystack' ? 'checked' : '' }}
                                       class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                                <div class="ml-3 flex-1">
                                    <span class="block text-sm font-medium text-gray-900">Paystack</span>
                                    <span class="block text-sm text-gray-500">Online payments via Paystack</span>
                                </div>
                            </label>
                            
                            <label class="relative border rounded-lg p-4 flex cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="default_payment_gateway" value="flutterwave" 
                                       {{ old('default_payment_gateway', \App\Helpers\SettingsHelper::get('default_payment_gateway', 'paystack')) == 'flutterwave' ? 'checked' : '' }}
                                       class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                                <div class="ml-3 flex-1">
                                    <span class="block text-sm font-medium text-gray-900">Flutterwave</span>
                                    <span class="block text-sm text-gray-500">Online payments via Flutterwave</span>
                                </div>
                            </label>
                            
                            <label class="relative border rounded-lg p-4 flex cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="default_payment_gateway" value="cash" 
                                       {{ old('default_payment_gateway', \App\Helpers\SettingsHelper::get('default_payment_gateway', 'paystack')) == 'cash' ? 'checked' : '' }}
                                       class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                                <div class="ml-3 flex-1">
                                    <span class="block text-sm font-medium text-gray-900">Cash on Delivery</span>
                                    <span class="block text-sm text-gray-500">Pay when you receive items</span>
                                </div>
                            </label>
                        </div>
                        @error('default_payment_gateway')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cash on Delivery -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">Enable Cash on Delivery</h4>
                            <p class="text-sm text-gray-500">Allow customers to pay when they receive their order</p>
                        </div>
                        <div>
                            <input type="hidden" name="enable_cash_on_delivery" value="0">
                            <input type="checkbox" id="enable_cash_on_delivery" name="enable_cash_on_delivery" value="1" 
                                   {{ old('enable_cash_on_delivery', \App\Helpers\SettingsHelper::get('enable_cash_on_delivery', true)) ? 'checked' : '' }}
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paystack Settings -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Paystack Configuration</h3>
                
                <!-- Production Keys -->
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Production Keys</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="paystack_public_key" class="block text-sm font-medium text-gray-700 mb-1">
                                Production Public Key
                            </label>
                            <input type="password" id="paystack_public_key" name="paystack_public_key" 
                                   value="{{ old('paystack_public_key', \App\Helpers\SettingsHelper::get('paystack_public_key')) }}"
                                   class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            <p class="mt-1 text-sm text-gray-500">
                                Your Paystack production public API key (pk_live_*)
                            </p>
                            @error('paystack_public_key')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="paystack_secret_key" class="block text-sm font-medium text-gray-700 mb-1">
                                Production Secret Key
                            </label>
                            <input type="password" id="paystack_secret_key" name="paystack_secret_key" 
                                   value="{{ old('paystack_secret_key', \App\Helpers\SettingsHelper::get('paystack_secret_key')) }}"
                                   class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            <p class="mt-1 text-sm text-gray-500">
                                Your Paystack production secret API key (sk_live_*)
                            </p>
                            @error('paystack_secret_key')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Test Mode Keys -->
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Test/Sandbox Keys</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="paystack_test_public_key" class="block text-sm font-medium text-gray-700 mb-1">
                                Test Public Key
                            </label>
                            <input type="password" id="paystack_test_public_key" name="paystack_test_public_key" 
                                   value="{{ old('paystack_test_public_key', \App\Helpers\SettingsHelper::get('paystack_test_public_key')) }}"
                                   class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            <p class="mt-1 text-sm text-gray-500">
                                Your Paystack test public API key (pk_test_*)
                            </p>
                            @error('paystack_test_public_key')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="paystack_test_secret_key" class="block text-sm font-medium text-gray-700 mb-1">
                                Test Secret Key
                            </label>
                            <input type="password" id="paystack_test_secret_key" name="paystack_test_secret_key" 
                                   value="{{ old('paystack_test_secret_key', \App\Helpers\SettingsHelper::get('paystack_test_secret_key')) }}"
                                   class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            <p class="mt-1 text-sm text-gray-500">
                                Your Paystack test secret API key (sk_test_*)
                            </p>
                            @error('paystack_test_secret_key')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flutterwave Settings -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Flutterwave Configuration</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="flutterwave_public_key" class="block text-sm font-medium text-gray-700 mb-1">
                            Public Key
                        </label>
                        <input type="password" id="flutterwave_public_key" name="flutterwave_public_key" 
                               value="{{ old('flutterwave_public_key', \App\Helpers\SettingsHelper::get('flutterwave_public_key')) }}"
                               class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        <p class="mt-1 text-sm text-gray-500">
                            Your Flutterwave public API key
                        </p>
                        @error('flutterwave_public_key')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="flutterwave_secret_key" class="block text-sm font-medium text-gray-700 mb-1">
                            Secret Key
                        </label>
                        <input type="password" id="flutterwave_secret_key" name="flutterwave_secret_key" 
                               value="{{ old('flutterwave_secret_key', \App\Helpers\SettingsHelper::get('flutterwave_secret_key')) }}"
                               class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        <p class="mt-1 text-sm text-gray-500">
                            Your Flutterwave secret API key
                        </p>
                        @error('flutterwave_secret_key')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Test Mode -->
            <div class="pb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Test Mode</h3>
                        <p class="text-sm text-gray-600">
                            Enable test mode to use sandbox payment credentials
                        </p>
                    </div>
                    <div>
                        <input type="hidden" name="test_mode" value="0">
                        <input type="checkbox" id="test_mode" name="test_mode" value="1" 
                               {{ old('test_mode', \App\Helpers\SettingsHelper::get('test_mode', true)) ? 'checked' : '' }}
                               class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end">
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection