<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Helpers\SettingsHelper;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Display settings index page.
     */
    public function index()
    {
        // Create default settings if they don't exist
        $this->createDefaultSettings();
        
        return view('admin.settings.index');
    }

    /**
     * Create default settings for the application.
     */
    private function createDefaultSettings()
    {
        $defaultSettings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => config('app.name'),
                'type' => 'string',
                'group' => 'general',
                'label' => 'Site Name',
                'order' => 1,
                'is_public' => true,
            ],
            [
                'key' => 'site_email',
                'value' => config('mail.from.address'),
                'type' => 'email',
                'group' => 'general',
                'label' => 'Site Email',
                'order' => 2,
                'is_public' => true,
            ],
            [
                'key' => 'site_phone',
                'value' => '',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Site Phone',
                'order' => 3,
                'is_public' => true,
            ],
            [
                'key' => 'site_address',
                'value' => '',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Site Address',
                'order' => 4,
                'is_public' => true,
            ],
            [
                'key' => 'site_currency',
                'value' => 'NGN',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Currency Code',
                'order' => 5,
                'is_public' => true,
            ],
            [
                'key' => 'site_currency_symbol',
                'value' => '₦',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Currency Symbol',
                'order' => 6,
                'is_public' => true,
            ],
            [
                'key' => 'site_description',
                'value' => '',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Site Description',
                'order' => 7,
                'is_public' => true,
            ],
            [
                'key' => 'site_logo',
                'value' => '',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Site Logo URL',
                'order' => 8,
                'is_public' => true,
            ],
            [
                'key' => 'site_favicon',
                'value' => '',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Favicon URL',
                'order' => 9,
                'is_public' => true,
            ],
            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'general',
                'label' => 'Maintenance Mode',
                'order' => 10,
                'is_public' => false,
            ],

            // Payment Settings
            [
                'key' => 'default_payment_gateway',
                'value' => 'paystack',
                'type' => 'string',
                'group' => 'payment',
                'label' => 'Default Payment Gateway',
                'order' => 1,
                'is_public' => true,
            ],
            [
                'key' => 'enable_cash_on_delivery',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'payment',
                'label' => 'Enable Cash on Delivery',
                'order' => 2,
                'is_public' => true,
            ],
            [
                'key' => 'test_mode',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'payment',
                'label' => 'Test Mode',
                'order' => 3,
                'is_public' => false,
            ],

            // Shipping Settings
            [
                'key' => 'shipping_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'shipping',
                'label' => 'Enable Shipping',
                'order' => 1,
                'is_public' => true,
            ],
            [
                'key' => 'shipping_method',
                'value' => 'flat_rate',
                'type' => 'string',
                'group' => 'shipping',
                'label' => 'Shipping Method',
                'order' => 2,
                'is_public' => true,
            ],
            [
                'key' => 'shipping_fee',
                'value' => '1000',
                'type' => 'number',
                'group' => 'shipping',
                'label' => 'Shipping Fee',
                'order' => 3,
                'is_public' => true,
            ],
            [
                'key' => 'free_shipping_threshold',
                'value' => '10000',
                'type' => 'number',
                'group' => 'shipping',
                'label' => 'Free Shipping Threshold',
                'order' => 4,
                'is_public' => true,
            ],
            [
                'key' => 'estimated_delivery_days',
                'value' => '3',
                'type' => 'number',
                'group' => 'shipping',
                'label' => 'Estimated Delivery Days',
                'order' => 5,
                'is_public' => true,
            ],
            [
                'key' => 'tax_rate',
                'value' => '7.5',
                'type' => 'number',
                'group' => 'general',
                'label' => 'Tax Rate (%)',
                'order' => 11,
                'is_public' => true,
            ],

            // Paystack Payment Settings
            [
                'key' => 'paystack_test_public_key',
                'value' => '',
                'type' => 'string',
                'group' => 'payment',
                'label' => 'Paystack Test Public Key',
                'order' => 4,
                'is_public' => false,
            ],
            [
                'key' => 'paystack_test_secret_key',
                'value' => '',
                'type' => 'string',
                'group' => 'payment',
                'label' => 'Paystack Test Secret Key',
                'order' => 5,
                'is_public' => false,
            ],
            [
                'key' => 'paystack_public_key',
                'value' => '',
                'type' => 'string',
                'group' => 'payment',
                'label' => 'Paystack Public Key',
                'order' => 6,
                'is_public' => false,
            ],
            [
                'key' => 'paystack_secret_key',
                'value' => '',
                'type' => 'string',
                'group' => 'payment',
                'label' => 'Paystack Secret Key',
                'order' => 7,
                'is_public' => false,
            ],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }

    /**
     * Get all settings grouped by category.
     */
    public function getAllSettings()
    {
        $settings = Setting::orderBy('group')->orderBy('order')->get();
        return response()->json([
            'success' => true,
            'data' => $settings->groupBy('group')
        ]);
    }

    /**
     * Update settings.
     */
    public function update(Request $request)
    {
        $settings = $request->except(['_token', '_method']);
        
        foreach ($settings as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => $value]);
            }
        }
        
        // Clear settings cache after update
        SettingsHelper::clearCache();

        return redirect()->back()->with('success', 'Settings updated successfully!');
    }
}