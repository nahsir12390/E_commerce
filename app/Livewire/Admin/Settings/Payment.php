<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use App\Models\Setting;

class Payment extends Component
{
    public $settings = [];

    protected $rules = [
        'settings.paystack_test_public_key' => 'nullable|string',
        'settings.paystack_test_secret_key' => 'nullable|string',
        'settings.paystack_public_key' => 'nullable|string',
        'settings.paystack_secret_key' => 'nullable|string',
        'settings.default_payment_gateway' => 'required|in:paystack,cash_on_delivery',
        'settings.enable_cash_on_delivery' => 'boolean',
        'settings.test_mode' => 'boolean',
    ];

    public function mount()
    {
        $settings = Setting::where('group', 'payment')->get();
        
        foreach ($settings as $setting) {
            $this->settings[$setting->key] = $setting->value;
        }

        $defaults = [
            'default_payment_gateway' => 'paystack',
            'enable_cash_on_delivery' => true,
            'test_mode' => true,
            'paystack_test_public_key' => '',
            'paystack_test_secret_key' => '',
            'paystack_public_key' => '',
            'paystack_secret_key' => '',
        ];

        foreach ($defaults as $key => $value) {
            if (!isset($this->settings[$key])) {
                $this->settings[$key] = $value;
            }
        }
    }

    public function save()
    {
        $this->validate();

        foreach ($this->settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'type' => 'string',
                    'group' => 'payment',
                    'label' => $this->getLabel($key),
                    'order' => $this->getOrder($key),
                ]
            );
        }

        $this->dispatch('notify', 'Payment settings saved successfully!', 'success');
    }

    private function getLabel($key)
    {
        $labels = [
            'paystack_test_public_key' => 'Paystack Test Public Key',
            'paystack_test_secret_key' => 'Paystack Test Secret Key',
            'paystack_public_key' => 'Paystack Public Key',
            'paystack_secret_key' => 'Paystack Secret Key',
            'default_payment_gateway' => 'Default Payment Gateway',
            'enable_cash_on_delivery' => 'Enable Cash on Delivery',
            'test_mode' => 'Test Mode',
        ];

        return $labels[$key] ?? ucwords(str_replace('_', ' ', $key));
    }

    private function getOrder($key)
    {
        $order = [
            'default_payment_gateway' => 1,
            'enable_cash_on_delivery' => 2,
            'test_mode' => 3,
            'paystack_test_public_key' => 4,
            'paystack_test_secret_key' => 5,
            'paystack_public_key' => 6,
            'paystack_secret_key' => 7,
        ];

        return $order[$key] ?? 99;
    }

    public function render()
    {
        return view('livewire.admin.settings.payment');
    }
}