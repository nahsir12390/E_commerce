<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use App\Models\Setting;

class Shipping extends Component
{
    public $settings = [];

    protected $rules = [
        'settings.shipping_enabled' => 'boolean',
        'settings.free_shipping_threshold' => 'nullable|numeric|min:0',
        'settings.shipping_fee' => 'nullable|numeric|min:0',
        'settings.shipping_method' => 'required|in:flat_rate,free,calculated',
        'settings.estimated_delivery_days' => 'nullable|integer|min:1',
    ];

    public function mount()
    {
        $settings = Setting::where('group', 'shipping')->get();
        
        foreach ($settings as $setting) {
            $this->settings[$setting->key] = $setting->value;
        }

        $defaults = [
            'shipping_enabled' => true,
            'shipping_method' => 'flat_rate',
            'shipping_fee' => 1000,
            'free_shipping_threshold' => 10000,
            'estimated_delivery_days' => 3,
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
                    'group' => 'shipping',
                    'label' => $this->getLabel($key),
                    'order' => $this->getOrder($key),
                ]
            );
        }

        $this->dispatch('notify', 'Shipping settings saved successfully!', 'success');
    }

    private function getLabel($key)
    {
        $labels = [
            'shipping_enabled' => 'Enable Shipping',
            'free_shipping_threshold' => 'Free Shipping Threshold',
            'shipping_fee' => 'Shipping Fee',
            'shipping_method' => 'Shipping Method',
            'estimated_delivery_days' => 'Estimated Delivery Days',
        ];

        return $labels[$key] ?? ucwords(str_replace('_', ' ', $key));
    }

    private function getOrder($key)
    {
        $order = [
            'shipping_enabled' => 1,
            'shipping_method' => 2,
            'shipping_fee' => 3,
            'free_shipping_threshold' => 4,
            'estimated_delivery_days' => 5,
        ];

        return $order[$key] ?? 99;
    }

    public function render()
    {
        return view('livewire.admin.settings.shipping');
    }
}