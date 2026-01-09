<div class="p-6">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <!-- Page Header -->
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-lg font-medium text-gray-900">General Settings</h2>
                <p class="text-sm text-gray-600">Configure basic site settings</p>
                @if(session('success'))
                    <div class="mt-2 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif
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

        <!-- Site Information -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-md font-medium text-gray-900 mb-4">Site Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Site Name -->
                <div>
                    <label for="site_name" class="block text-sm font-medium text-gray-700 mb-1">
                        Site Name *
                    </label>
                    <input type="text" id="site_name" name="site_name" wire:model="settings.site_name"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    @error('settings.site_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Site Email -->
                <div>
                    <label for="site_email" class="block text-sm font-medium text-gray-700 mb-1">
                        Site Email *
                    </label>
                    <input type="email" id="site_email" name="site_email" wire:model="settings.site_email"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    @error('settings.site_email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Site Phone -->
                <div>
                    <label for="site_phone" class="block text-sm font-medium text-gray-700 mb-1">
                        Site Phone
                    </label>
                    <input type="text" id="site_phone" name="site_phone" wire:model="settings.site_phone"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>

                <!-- Site Address -->
                <div class="md:col-span-2">
                    <label for="site_address" class="block text-sm font-medium text-gray-700 mb-1">
                        Site Address
                    </label>
                    <textarea id="site_address" name="site_address" wire:model="settings.site_address" rows="2"
                              class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md"></textarea>
                </div>
            </div>
        </div>

        <!-- Currency Settings -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-md font-medium text-gray-900 mb-4">Currency & Tax Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Currency Code -->
                <div>
                    <label for="site_currency" class="block text-sm font-medium text-gray-700 mb-1">
                        Currency Code *
                    </label>
                    <select id="site_currency" name="site_currency" wire:model="settings.site_currency"
                            class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        <option value="NGN">NGN - Nigerian Naira</option>
                        <option value="USD">USD - US Dollar</option>
                        <option value="EUR">EUR - Euro</option>
                        <option value="GBP">GBP - British Pound</option>
                        <option value="GHS">GHS - Ghanaian Cedi</option>
                        <option value="KES">KES - Kenyan Shilling</option>
                    </select>
                    @error('settings.site_currency')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Currency Symbol -->
                <div>
                    <label for="site_currency_symbol" class="block text-sm font-medium text-gray-700 mb-1">
                        Currency Symbol *
                    </label>
                    <input type="text" id="site_currency_symbol" name="site_currency_symbol" wire:model="settings.site_currency_symbol"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    @error('settings.site_currency_symbol')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tax Rate -->
                <div>
                    <label for="tax_rate" class="block text-sm font-medium text-gray-700 mb-1">
                        Tax Rate (%) *
                    </label>
                    <input type="number" id="tax_rate" name="tax_rate" wire:model="settings.tax_rate" 
                           step="0.01" min="0" max="100"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    @error('settings.tax_rate')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Site Appearance -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-md font-medium text-gray-900 mb-4">Site Appearance</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Site Description -->
                <div class="md:col-span-2">
                    <label for="site_description" class="block text-sm font-medium text-gray-700 mb-1">
                        Site Description
                    </label>
                    <textarea id="site_description" name="site_description" wire:model="settings.site_description" rows="3"
                              class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md"></textarea>
                    <p class="mt-1 text-sm text-gray-500">
                        Brief description of your store for SEO purposes
                    </p>
                </div>

                <!-- Site Logo URL -->
                <div>
                    <label for="site_logo" class="block text-sm font-medium text-gray-700 mb-1">
                        Site Logo URL
                    </label>
                    <input type="text" id="site_logo" name="site_logo" wire:model="settings.site_logo"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    <p class="mt-1 text-sm text-gray-500">
                        URL to your site logo image
                    </p>
                </div>

                <!-- Favicon URL -->
                <div>
                    <label for="site_favicon" class="block text-sm font-medium text-gray-700 mb-1">
                        Favicon URL
                    </label>
                    <input type="text" id="site_favicon" name="site_favicon" wire:model="settings.site_favicon"
                           class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    <p class="mt-1 text-sm text-gray-500">
                        URL to your favicon (16x16 or 32x32 pixels)
                    </p>
                </div>
            </div>
        </div>

        <!-- Maintenance Mode -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-md font-medium text-gray-900">Maintenance Mode</h3>
                    <p class="text-sm text-gray-600">
                        When enabled, only administrators can access the site
                    </p>
                </div>
                <div>
                    <input type="hidden" name="maintenance_mode" wire:model="settings.maintenance_mode">
                    <button type="button" 
                            wire:click="$toggle('settings.maintenance_mode')"
                            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            :class="{ 'bg-red-600': @entangle('settings.maintenance_mode'), 'bg-gray-200': !@entangle('settings.maintenance_mode') }">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" 
                              :class="{ 'translate-x-5': @entangle('settings.maintenance_mode'), 'translate-x-0': !@entangle('settings.maintenance_mode') }"></span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>