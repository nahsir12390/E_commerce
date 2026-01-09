<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;
use App\Models\User;

class Show extends Component
{
    public $user;
    public $userId;
    public $name;
    public $email;
    public $phone;
    public $address;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string',
    ];

    public function mount($user)
    {
        $this->user = $user;
        $this->userId = $user->id;
        $this->rules['email'] .= $this->userId;
        
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->address = $user->address;
    }

    public function update()
    {
        $this->validate();

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
        ]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'User updated successfully!'
        ]);
    }

    public function render()
    {
        $this->user->load(['orders' => function ($query) {
            $query->latest()->take(10);
        }]);

        $stats = [
            'total_orders' => $this->user->orders()->count(),
            'total_spent' => $this->user->orders()->where('payment_status', 'paid')->sum('total'),
            'pending_orders' => $this->user->orders()->where('status', 'pending')->count(),
            'completed_orders' => $this->user->orders()->where('status', 'completed')->count(),
        ];

        return view('livewire.admin.users.show', [
            'user' => $this->user,
            'stats' => $stats,
        ]);
    }
}