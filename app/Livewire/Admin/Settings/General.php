<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use App\Models\Setting;

class General extends Component
{
    public $settings = [];

    protected $rules = [
        'settings.site_name' => 'required|string|max:255',
        'settings.site_email' => 'required|email',
        'settings.site_phone' => 'nullable|string|max:20',
        'settings.site_address' => 'nullable|string',
        'settings.site_currency' => 'required|string|size:3',
        'settings.site_currency_symbol' => 'required|string|max:5',
        'settings.site_description' => 'nullable|string',
        'settings.site_logo' => 'nullable|string',
        'settings.site_favicon' => 'nullable|string',
        'settings.tax_rate' => 'nullable|numeric|min:0|max:100',
        'settings.maintenance_mode' => 'boolean',
    ];

    public function mount()
    {
        // Load all general settings
        $settings = Setting::where('group', 'general')->get();
        
        foreach ($settings as $setting) {
            $this->settings[$setting->key] = $setting->value;
        }

        // Set default values if not exists
        $defaults = [
            'site_name' => config('app.name'),
            'site_email' => config('mail.from.address'),
            'site_currency' => 'NGN',
            'site_currency_symbol' => '₦',
            'tax_rate' => '7.5',
            'maintenance_mode' => false,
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
                    'group' => 'general',
                    'label' => $this->getLabel($key),
                    'order' => $this->getOrder($key),
                ]
            );
        }

        $this->dispatch('notify', 'Settings saved successfully!', 'success');
    }

    private function getLabel($key)
    {
        $labels = [
            'site_name' => 'Site Name',
            'site_email' => 'Site Email',
            'site_phone' => 'Site Phone',
            'site_address' => 'Site Address',
            'site_currency' => 'Currency Code',
            'site_currency_symbol' => 'Currency Symbol',
            'site_description' => 'Site Description',
            'site_logo' => 'Site Logo URL',
            'site_favicon' => 'Favicon URL',
            'tax_rate' => 'Tax Rate (%)',
            'maintenance_mode' => 'Maintenance Mode',
        ];

        return $labels[$key] ?? ucwords(str_replace('_', ' ', $key));
    }

    private function getOrder($key)
    {
        $order = [
            'site_name' => 1,
            'site_email' => 2,
            'site_phone' => 3,
            'site_address' => 4,
            'site_currency' => 5,
            'site_currency_symbol' => 6,
            'site_description' => 7,
            'site_logo' => 8,
            'site_favicon' => 9,
            'tax_rate' => 10,
            'maintenance_mode' => 11,
        ];

        return $order[$key] ?? 99;
    }

    public function render()
    {
        return view('livewire.admin.settings.general');
    }
}