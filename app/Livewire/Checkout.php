<?php

namespace App\Livewire;

use Livewire\Component;
use App\Helpers\SettingsHelper;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;

class Checkout extends Component
{
    public $cart = [];
    public $subtotal = 0;
    public $tax = 0;
    public $taxRate = 0;
    public $shipping = 0;
    public $total = 0;
    public $freeShippingThreshold = 0;
    public $loading = false;
    public $checkoutError = '';
    public $hasFreeShipping = false;
    public $freeShippingProgress = 0;
    public $remainingForFreeShipping = 0;
    
    // Formatted values
    public $formattedSubtotal = '₦0.00';
    public $formattedTax = '₦0.00';
    public $formattedShipping = '₦0.00';
    public $formattedTotal = '₦0.00';
    
    // Shipping address
    public $shipping_first_name = '';
    public $shipping_last_name = '';
    public $shipping_email = '';
    public $shipping_phone = '';
    public $shipping_address = '';
    public $shipping_city = '';
    public $shipping_state = '';
    public $shipping_country = 'Nigeria';
    public $shipping_postal_code = '';
    
    public $same_as_shipping = true;
    
    // Billing address
    public $billing_first_name = '';
    public $billing_last_name = '';
    public $billing_email = '';
    public $billing_phone = '';
    public $billing_address = '';
    public $billing_city = '';
    public $billing_state = '';
    public $billing_country = 'Nigeria';
    public $billing_postal_code = '';
    
    // Notes
    public $notes = '';
    
    // Settings
    public $currencySymbol = '₦';
    public $availablePaymentMethods = [];
    public $payment_method = '';
    
    protected $rules = [
        'shipping_first_name' => 'required|string|max:255',
        'shipping_last_name' => 'required|string|max:255',
        'shipping_email' => 'required|email',
        'shipping_phone' => 'required|string|max:20',
        'shipping_address' => 'required|string',
        'shipping_city' => 'required|string|max:100',
        'shipping_state' => 'required|string|max:100',
        'shipping_country' => 'required|string|max:100',
        'shipping_postal_code' => 'required|string|max:20',
        'notes' => 'nullable|string|max:500',
        
        // Billing validation
        'billing_first_name' => 'required_if:same_as_shipping,false|nullable|string|max:255',
        'billing_last_name' => 'required_if:same_as_shipping,false|nullable|string|max:255',
        'billing_email' => 'required_if:same_as_shipping,false|nullable|email',
        'billing_phone' => 'required_if:same_as_shipping,false|nullable|string|max:20',
        'billing_address' => 'required_if:same_as_shipping,false|nullable|string',
        'billing_city' => 'required_if:same_as_shipping,false|nullable|string|max:100',
        'billing_state' => 'required_if:same_as_shipping,false|nullable|string|max:100',
        'billing_country' => 'required_if:same_as_shipping,false|nullable|string|max:100',
        'billing_postal_code' => 'required_if:same_as_shipping,false|nullable|string|max:20',
    ];

    public function mount()
    {
        // Load user data if authenticated
        if (Auth::check()) {
            $user = Auth::user();
            $this->shipping_first_name = $user->name ?? '';
            $this->shipping_email = $user->email;
        }
        
        // Load cart
        $this->loadCart();
        
        // Load settings
        $this->loadSettings();
        
        // Load payment methods
        $this->loadPaymentMethods();
        
        // Set default payment method
        if (!empty($this->availablePaymentMethods)) {
            $this->payment_method = $this->availablePaymentMethods[0];
        }
        
        // Calculate totals
        $this->calculateTotals();
    }

    public function loadCart()
    {
        $this->cart = session('cart', []);
        $this->calculateTotals();
    }

    public function loadSettings()
    {
        $this->taxRate = SettingsHelper::get('tax_rate', 7.5) / 100;
        $this->freeShippingThreshold = SettingsHelper::freeShippingThreshold();
        $this->shipping = SettingsHelper::shippingFee();
        $this->currencySymbol = SettingsHelper::get('site_currency_symbol', '₦');
    }

    public function loadPaymentMethods()
    {
        $this->availablePaymentMethods = [];

        $paystackSecret = SettingsHelper::paystackSecretKey();
        if ($paystackSecret && strlen($paystackSecret) > 20 && !preg_match('/^(test|demo)/i', $paystackSecret)) {
            $this->availablePaymentMethods[] = 'paystack';
        }

        if (SettingsHelper::isCashOnDeliveryEnabled()) {
            $this->availablePaymentMethods[] = 'cash_on_delivery';
        }
    }

    public function calculateTotals()
    {
        $this->subtotal = 0;
        foreach ($this->cart as $item) {
            $this->subtotal += $item['price'] * $item['quantity'];
        }

        $this->tax = $this->subtotal * $this->taxRate;
        
        // Free shipping threshold
        if ($this->subtotal >= $this->freeShippingThreshold) {
            $this->shipping = 0;
            $this->hasFreeShipping = true;
        } else {
            $this->shipping = SettingsHelper::shippingFee();
            $this->hasFreeShipping = false;
        }
        
        // Calculate free shipping progress
        if ($this->freeShippingThreshold > 0) {
            $this->freeShippingProgress = min(100, ($this->subtotal / $this->freeShippingThreshold) * 100);
            $this->remainingForFreeShipping = max(0, $this->freeShippingThreshold - $this->subtotal);
        } else {
            $this->freeShippingProgress = 100;
            $this->remainingForFreeShipping = 0;
        }
        
        $this->total = $this->subtotal + $this->tax + $this->shipping;
        
        // Format currency values
        $this->formattedSubtotal = $this->currencySymbol . number_format($this->subtotal, 2);
        $this->formattedTax = $this->currencySymbol . number_format($this->tax, 2);
        $this->formattedShipping = $this->currencySymbol . number_format($this->shipping, 2);
        $this->formattedTotal = $this->currencySymbol . number_format($this->total, 2);
    }

    public function updatedSameAsShipping($value)
    {
        if ($value) {
            // Clear billing address
            $this->billing_first_name = '';
            $this->billing_last_name = '';
            $this->billing_email = '';
            $this->billing_phone = '';
            $this->billing_address = '';
            $this->billing_city = '';
            $this->billing_state = '';
            $this->billing_country = 'Nigeria';
            $this->billing_postal_code = '';
        }
    }

    public function submitOrder()
    {
        // Validate form
        $this->validate();

        try {
            \Illuminate\Support\Facades\Log::info('=== CHECKOUT SUBMISSION START ===');
            \Illuminate\Support\Facades\Log::info('User ID: ' . Auth::id());
            \Illuminate\Support\Facades\Log::info('Cart items: ' . count($this->cart));
            \Illuminate\Support\Facades\Log::info('Total: ' . $this->total);
            
            if (empty($this->cart)) {
                $this->checkoutError = 'Your cart is empty. Please add items before checking out.';
                \Illuminate\Support\Facades\Log::error('Cart is empty');
                return;
            }
            
            // Create the order
            \Illuminate\Support\Facades\Log::info('Creating order...');
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . time(),
                'subtotal' => (int)($this->subtotal * 100) / 100,
                'tax' => (int)($this->tax * 100) / 100,
                'shipping' => (int)($this->shipping * 100) / 100,
                'total' => (int)($this->total * 100) / 100,
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $this->notes,
                
                // Shipping address
                'shipping_first_name' => $this->shipping_first_name,
                'shipping_last_name' => $this->shipping_last_name,
                'shipping_email' => $this->shipping_email,
                'shipping_phone' => $this->shipping_phone,
                'shipping_address' => $this->shipping_address,
                'shipping_city' => $this->shipping_city,
                'shipping_state' => $this->shipping_state,
                'shipping_country' => $this->shipping_country,
                'shipping_postal_code' => $this->shipping_postal_code,
                
                // Billing address
                'billing_first_name' => $this->same_as_shipping ? $this->shipping_first_name : $this->billing_first_name,
                'billing_last_name' => $this->same_as_shipping ? $this->shipping_last_name : $this->billing_last_name,
                'billing_email' => $this->same_as_shipping ? $this->shipping_email : $this->billing_email,
                'billing_phone' => $this->same_as_shipping ? $this->shipping_phone : $this->billing_phone,
                'billing_address' => $this->same_as_shipping ? $this->shipping_address : $this->billing_address,
                'billing_city' => $this->same_as_shipping ? $this->shipping_city : $this->billing_city,
                'billing_state' => $this->same_as_shipping ? $this->shipping_state : $this->billing_state,
                'billing_country' => $this->same_as_shipping ? $this->shipping_country : $this->billing_country,
                'billing_postal_code' => $this->same_as_shipping ? $this->shipping_postal_code : $this->billing_postal_code,
            ]);
            
            \Illuminate\Support\Facades\Log::info('Order created: ' . $order->id);
            
            // Create order items from cart
            \Illuminate\Support\Facades\Log::info('Creating order items...');
            foreach ($this->cart as $productId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'product_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['price'] * $item['quantity'],
                ]);
                \Illuminate\Support\Facades\Log::info('Created order item: product=' . $productId . ', qty=' . $item['quantity']);
            }
            
            \Illuminate\Support\Facades\Log::info('Order items created');
            
            // Clear cart
            session()->forget('cart');
            
            \Illuminate\Support\Facades\Log::info('Cart cleared, redirecting to payment.index with order: ' . $order->id);
            
            // Redirect to payment using standard redirect
            return redirect()->route('payment.index', $order);
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Checkout error: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error('Stack trace: ' . $e->getTraceAsString());
            $this->checkoutError = 'An error occurred while creating your order: ' . $e->getMessage();
        }
    }

    public function submitCheckout()
    {
        $this->submitOrder();
    }

    public function formatCurrency($amount)
    {
        return $this->currencySymbol . ' ' . number_format($amount, 2);
    }

    public function getFreeShippingProgress()
    {
        if ($this->freeShippingThreshold == 0) return 100;
        return min(100, ($this->subtotal / $this->freeShippingThreshold) * 100);
    }

    public function getRemainingForFreeShipping()
    {
        return max(0, $this->freeShippingThreshold - $this->subtotal);
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
