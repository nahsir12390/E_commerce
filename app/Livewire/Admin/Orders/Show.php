<?php

namespace App\Livewire\Admin\Orders;

use Livewire\Component;
use App\Models\Order;

class Show extends Component
{
    public $order;
    public $orderId;
    public $status;
    public $payment_status;
    public $notes;
    public $tracking_number;
    public $shipping_carrier;

    protected $rules = [
        'status' => 'required|in:pending,processing,completed,cancelled,failed',
        'payment_status' => 'required|in:pending,paid,failed,refunded',
        'notes' => 'nullable|string',
        'tracking_number' => 'nullable|string|max:100',
        'shipping_carrier' => 'nullable|string|max:100',
    ];

    public function mount($order)
    {
        $this->order = $order;
        $this->orderId = $order->id;
        
        $this->status = $order->status;
        $this->payment_status = $order->payment_status;
        $this->notes = $order->notes;
        $this->tracking_number = $order->tracking_number;
        $this->shipping_carrier = $order->shipping_carrier;
    }

    public function update()
    {
        $this->validate();

        $this->order->update([
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'notes' => $this->notes,
            'tracking_number' => $this->tracking_number,
            'shipping_carrier' => $this->shipping_carrier,
        ]);

        // If status changed to completed and payment wasn't marked paid, mark it as paid
        if ($this->status === 'completed' && $this->payment_status !== 'paid') {
            $this->order->update(['payment_status' => 'paid']);
            $this->payment_status = 'paid';
        }

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Order updated successfully!'
        ]);
    }

    public function render()
    {
        $this->order->load(['user', 'items.product']);
        
        $statuses = [
            'pending' => 'Pending',
            'processing' => 'Processing',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'failed' => 'Failed',
        ];

        $paymentStatuses = [
            'pending' => 'Pending',
            'paid' => 'Paid',
            'failed' => 'Failed',
            'refunded' => 'Refunded',
        ];

        return view('livewire.admin.orders.show', [
            'order' => $this->order,
            'statuses' => $statuses,
            'paymentStatuses' => $paymentStatuses,
        ]);
    }
}