<div>
    <form wire:submit="save" class="space-y-8">
        <!-- Payment Gateway Settings -->
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6 pb-4 border-b border-gray-200">Payment Gateway Settings</h3>
            
            <!-- Default Payment Gateway -->
            <div class="mb-8">
                <label for="default_payment_gateway" class="block text-sm font-medium text-gray-700 mb-3">
                    Default Payment Gateway *
                </label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Paystack Option -->
                    <div>
                        <input type="radio" 
                               id="paystack_gateway"
                               wire:model="settings.default_payment_gateway"
                               value="paystack"
                               class="sr-only">
                        <label for="paystack_gateway" 
                               class="cursor-pointer block p-4 border-2 rounded-lg {{ ($settings['default_payment_gateway'] ?? 'paystack') === 'paystack' ? 'border-red-500 bg-red-50' : 'border-gray-300 hover:border-gray-400' }}">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-md bg-purple-600 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <span class="block text-sm font-medium text-gray-900">Paystack</span>
                                    <span class="block text-sm text-gray-500">Popular in Nigeria</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Flutterwave Option -->
                    <div>
                        <input type="radio" 
                               id="flutterwave_gateway"
                               wire:model="settings.default_payment_gateway"
                               value="flutterwave"
                               class="sr-only">
                        <label for="flutterwave_gateway" 
                               class="cursor-pointer block p-4 border-2 rounded-lg {{ ($settings['default_payment_gateway'] ?? 'paystack') === 'flutterwave' ? 'border-red-500 bg-red-50' : 'border-gray-300 hover:border-gray-400' }}">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-md bg-orange-500 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <span class="block text-sm font-medium text-gray-900">Flutterwave</span>
                                    <span class="block text-sm text-gray-500">African payments</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Cash on Delivery Option -->
                    <div>
                        <input type="radio" 
                               id="cash_gateway"
                               wire:model="settings.default_payment_gateway"
                               value="cash"
                               class="sr-only">
                        <label for="cash_gateway" 
                               class="cursor-pointer block p-4 border-2 rounded-lg {{ ($settings['default_payment_gateway'] ?? 'paystack') === 'cash' ? 'border-red-500 bg-red-50' : 'border-gray-300 hover:border-gray-400' }}">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-md bg-green-600 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <span class="block text-sm font-medium text-gray-900">Cash</span>
                                    <span class="block text-sm text-gray-500">Cash on delivery</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
                @error('settings.default_payment_gateway')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Enable Cash on Delivery -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex-1">
                    <label for="enable_cash_on_delivery" class="text-sm font-medium text-gray-700">
                        Enable Cash on Delivery
                    </label>
                    <p class="text-sm text-gray-500 mt-1">
                        Allow customers to pay with cash when their order is delivered.
                    </p>
                </div>
                <button type="button"
                        wire:click="$set('settings.enable_cash_on_delivery', !($settings['enable_cash_on_delivery'] ?? true))"
                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 {{ ($settings['enable_cash_on_delivery'] ?? true) ? 'bg-red-600' : 'bg-gray-200' }}">
                    <span class="sr-only">Toggle cash on delivery</span>
                    <span class="translate-x-0 pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ ($settings['enable_cash_on_delivery'] ?? true) ? 'translate-x-5' : 'translate-x-0' }}">
                        <span class="opacity-0 duration-100 ease-out absolute inset-0 flex h-full w-full items-center justify-center transition-opacity {{ ($settings['enable_cash_on_delivery'] ?? true) ? 'opacity-0 duration-100 ease-out' : 'opacity-100 duration-200 ease-in' }}" aria-hidden="true">
                            <svg class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 12 12">
                                <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="opacity-100 duration-200 ease-in absolute inset-0 flex h-full w-full items-center justify-center transition-opacity {{ ($settings['enable_cash_on_delivery'] ?? true) ? 'opacity-100 duration-200 ease-in' : 'opacity-0 duration-100 ease-out' }}" aria-hidden="true">
                            <svg class="h-3 w-3 text-red-600" fill="currentColor" viewBox="0 0 12 12">
                                <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                            </svg>
                        </span>
                    </span>
                </button>
            </div>

            <!-- Test Mode -->
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <label for="test_mode" class="text-sm font-medium text-gray-700">
                        Test Mode
                    </label>
                    <p class="text-sm text-gray-500 mt-1">
                        Enable test mode to use sandbox credentials for payment gateways.
                    </p>
                </div>
                <button type="button"
                        wire:click="$set('settings.test_mode', !($settings['test_mode'] ?? true))"
                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 {{ ($settings['test_mode'] ?? true) ? 'bg-red-600' : 'bg-gray-200' }}">
                    <span class="sr-only">Toggle test mode</span>
                    <span class="translate-x-0 pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ ($settings['test_mode'] ?? true) ? 'translate-x-5' : 'translate-x-0' }}">
                        <span class="opacity-0 duration-100 ease-out absolute inset-0 flex h-full w-full items-center justify-center transition-opacity {{ ($settings['test_mode'] ?? true) ? 'opacity-0 duration-100 ease-out' : 'opacity-100 duration-200 ease-in' }}" aria-hidden="true">
                            <svg class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 12 12">
                                <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="opacity-100 duration-200 ease-in absolute inset-0 flex h-full w-full items-center justify-center transition-opacity {{ ($settings['test_mode'] ?? true) ? 'opacity-100 duration-200 ease-in' : 'opacity-0 duration-100 ease-out' }}" aria-hidden="true">
                            <svg class="h-3 w-3 text-red-600" fill="currentColor" viewBox="0 0 12 12">
                                <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                            </svg>
                        </span>
                    </span>
                </button>
            </div>
        </div>

        <!-- Paystack Configuration -->
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6 pb-4 border-b border-gray-200">Paystack Configuration</h3>
            
            <div class="space-y-6">
                <!-- Paystack Public Key -->
                <div>
                    <label for="paystack_public_key" class="block text-sm font-medium text-gray-700 mb-1">
                        Paystack Public Key
                    </label>
                    <div class="flex items-center space-x-2">
                        <input type="password" 
                               id="paystack_public_key"
                               wire:model="settings.paystack_public_key"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('settings.paystack_public_key') border-red-500 @enderror"
                               placeholder="{{ ($settings['test_mode'] ?? true) ? 'Test Public Key' : 'Live Public Key' }}">
                        <button type="button"
                                onclick="togglePassword('paystack_public_key')"
                                class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        Get your API keys from <a href="https://dashboard.paystack.com/#/settings/developers" target="_blank" class="text-red-600 hover:text-red-800">Paystack Dashboard</a>
                    </p>
                    @error('settings.paystack_public_key')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Paystack Secret Key -->
                <div>
                    <label for="paystack_secret_key" class="block text-sm font-medium text-gray-700 mb-1">
                        Paystack Secret Key
                    </label>
                    <div class="flex items-center space-x-2">
                        <input type="password" 
                               id="paystack_secret_key"
                               wire:model="settings.paystack_secret_key"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('settings.paystack_secret_key') border-red-500 @enderror"
                               placeholder="{{ ($settings['test_mode'] ?? true) ? 'Test Secret Key' : 'Live Secret Key' }}">
                        <button type="button"
                                onclick="togglePassword('paystack_secret_key')"
                                class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('settings.paystack_secret_key')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Test Mode Notice -->
                @if($settings['test_mode'] ?? true)
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex">
                            <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800">Test Mode Active</h3>
                                <div class="mt-2 text-sm text-blue-700">
                                    <p>Use test API keys from Paystack. No real transactions will be processed.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Flutterwave Configuration -->
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6 pb-4 border-b border-gray-200">Flutterwave Configuration</h3>
            
            <div class="space-y-6">
                <!-- Flutterwave Public Key -->
                <div>
                    <label for="flutterwave_public_key" class="block text-sm font-medium text-gray-700 mb-1">
                        Flutterwave Public Key
                    </label>
                    <div class="flex items-center space-x-2">
                        <input type="password" 
                               id="flutterwave_public_key"
                               wire:model="settings.flutterwave_public_key"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('settings.flutterwave_public_key') border-red-500 @enderror"
                               placeholder="{{ ($settings['test_mode'] ?? true) ? 'Test Public Key' : 'Live Public Key' }}">
                        <button type="button"
                                onclick="togglePassword('flutterwave_public_key')"
                                class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        Get your API keys from <a href="https://dashboard.flutterwave.com/dashboard/settings/developers" target="_blank" class="text-red-600 hover:text-red-800">Flutterwave Dashboard</a>
                    </p>
                    @error('settings.flutterwave_public_key')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Flutterwave Secret Key -->
                <div>
                    <label for="flutterwave_secret_key" class="block text-sm font-medium text-gray-700 mb-1">
                        Flutterwave Secret Key
                    </label>
                    <div class="flex items-center space-x-2">
                        <input type="password" 
                               id="flutterwave_secret_key"
                               wire:model="settings.flutterwave_secret_key"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('settings.flutterwave_secret_key') border-red-500 @enderror"
                               placeholder="{{ ($settings['test_mode'] ?? true) ? 'Test Secret Key' : 'Live Secret Key' }}">
                        <button type="button"
                                onclick="togglePassword('flutterwave_secret_key')"
                                class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('settings.flutterwave_secret_key')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex justify-end space-x-3">
                <button type="button"
                        wire:click="$refresh"
                        class="btn-secondary">
                    Reset Changes
                </button>
                <button type="submit"
                        class="btn-primary">
                    Save Payment Settings
                </button>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }
    </script>
    @endpush
</div>