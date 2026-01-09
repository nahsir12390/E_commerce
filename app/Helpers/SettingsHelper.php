<?php

namespace App\Helpers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsHelper
{
    protected static $cacheKey = 'app_settings';
    protected static $cacheTTL = 3600; // 1 hour

    public static function get($key, $default = null)
    {
        // Get all settings from cache
        $settings = Cache::remember(self::$cacheKey, self::$cacheTTL, function () {
            return Setting::all()->pluck('value', 'key')->toArray();
        });
        
        return $settings[$key] ?? $default;
    }

    public static function set($key, $value)
    {
        Setting::setValue($key, $value);
        // Clear cache so next request gets fresh data
        Cache::forget(self::$cacheKey);
    }

    public static function clearCache()
    {
        Cache::forget(self::$cacheKey);
    }

    public static function currency($amount)
    {
        $symbol = self::get('site_currency_symbol', '₦');
        $code = self::get('site_currency', 'NGN');
        
        return $symbol . number_format($amount, 2);
    }

    public static function shippingFee()
    {
        return (float) self::get('shipping_fee', 1000);
    }

    public static function freeShippingThreshold()
    {
        return (float) self::get('free_shipping_threshold', 10000);
    }

    public static function isMaintenanceMode()
    {
        return (bool) self::get('maintenance_mode', false);
    }

    public static function getPaymentGateway()
    {
        return self::get('default_payment_gateway', 'paystack');
    }

    public static function isCashOnDeliveryEnabled()
    {
        return (bool) self::get('enable_cash_on_delivery', true);
    }

    public static function isTestMode()
    {
        return (bool) self::get('test_mode', true);
    }

    public static function paystackPublicKey()
{
    $testMode = self::isTestMode();
    return $testMode 
        ? self::get('paystack_test_public_key')
        : self::get('paystack_public_key');
}

public static function paystackSecretKey()
{
    $testMode = self::isTestMode();
    return $testMode 
        ? self::get('paystack_test_secret_key')
        : self::get('paystack_secret_key');
}
public static function taxRate()
{
    return (float) self::get('tax_rate', 7.5);
}

public static function getShippingFee($subtotal = 0)
{
    $shippingFee = self::shippingFee();
    $freeShippingThreshold = self::freeShippingThreshold();
    
    if ($subtotal >= $freeShippingThreshold) {
        return 0;
    }
    
    return $shippingFee;
}

public static function calculateOrderTotal($subtotal)
{
    $tax = $subtotal * (self::taxRate() / 100);
    $shipping = self::getShippingFee($subtotal);
    
    return $subtotal + $tax + $shipping;
}
}
