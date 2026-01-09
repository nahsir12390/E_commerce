<div class="p-6">
    <form wire:submit.prevent="save" class="space-y-6">
        <!-- Page Header -->
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-lg font-medium text-gray-900">Shipping Settings</h2>
                <p class="text-sm text-gray-600">Configure shipping methods and rates</p>
            </div>
            <button type="submit" 
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg wire:loading.remove wire:target="save" class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Save Changes
            </button>
        </div>

        <!-- Enable Shipping -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-md font-medium text-gray-900">Enable Shipping</h3>
                    <p class="text-sm text-gray-600">
                        Enable or disable shipping calculation for orders
                    </p>
                </div>
                <div>
                    <button type="button" 
                            wire:click="$toggle('settings.shipping_enabled')"
                            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            :class="{ 'bg-red-600': @entangle('settings.shipping_enabled'), 'bg-gray-200': !@entangle('settings.shipping_enabled') }">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" 
                              :class="{ 'translate-x-5': @entangle('settings.shipping_enabled'), 'translate-x-0': !@entangle('settings.shipping_enabled') }"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Shipping Method -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-md font-medium text-gray-900 mb-4">Shipping Method</h3>
            <div class="space-y-4">
                <!-- Shipping Method Selection -->
                <div>
                    <label for="shipping_method" class="block text-sm font-medium text-gray-700 mb-2">
                        Shipping Method *
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="relative border rounded-lg p-4 flex cursor-pointer hover:bg-gray-50">
                            <input type="radio" wire:model="settings.shipping_method" value="flat_rate" 
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                            <div class="ml-3 flex-1">
                                <span class="block text-sm font-medium text-gray-900">Flat Rate</span>
                                <span class="block text-sm text-gray-500">Fixed shipping fee for all orders</span>
                            </div>
                        </label>
                        
                        <label class="relative border rounded-lg p-4 flex cursor-pointer hover:bg-gray-50">
                            <input type="radio" wire:model="settings.shipping_method" value="free" 
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                            <div class="ml-3 flex-1">
                                <span class="block text-sm font-medium text-gray-900">Free Shipping</span>
                                <span class="block text-sm text-gray-500">Free shipping for all orders</span>
                            </div>
                        </label>
                        
                        <label class="relative border rounded-lg p-4 flex cursor-pointer hover:bg-gray-50">
                            <input type="radio" wire:model="settings.shipping_method" value="calculated" 
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                            <div class="ml-3 flex-1">
                                <span class="block text-sm font-medium text-gray-900">Calculated</span>
                                <span class="block text-sm text-gray-500">Calculate based on weight/distance</span>
                            </div>
                        </label>
                    </div>
                    @error('settings.shipping_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Shipping Rates -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-md font-medium text-gray-900 mb-4">Shipping Rates</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Shipping Fee -->
                <div>
                    <label for="shipping_fee" class="block text-sm font-medium text-gray-700 mb-1">
                        Shipping Fee (₦)
                    </label>
                    <input type="number" id="shipping_fee" wire:model="settings.shipping_fee" step="0.01" min="0"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    @error('settings.shipping_fee')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">
                        Standard shipping fee for all orders
                    </p>
                </div>

                <!-- Free Shipping Threshold -->
                <div>
                    <label for="free_shipping_threshold" class="block text-sm font-medium text-gray-700 mb-1">
                        Free Shipping Threshold (₦)
                    </label>
                    <input type="number" id="free_shipping_threshold" wire:model="settings.free_shipping_threshold" step="0.01" min="0"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    @error('settings.free_shipping_threshold')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">
                        Orders above this amount get free shipping
                    </p>
                </div>

                <!-- Estimated Delivery Days -->
                <div>
                    <label for="estimated_delivery_days" class="block text-sm font-medium text-gray-700 mb-1">
                        Estimated Delivery Days
                    </label>
                    <input type="number" id="estimated_delivery_days" wire:model="settings.estimated_delivery_days" min="1"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    @error('settings.estimated_delivery_days')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">
                        Average days for order delivery
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>