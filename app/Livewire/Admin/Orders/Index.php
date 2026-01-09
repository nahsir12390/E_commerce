<?php

namespace App\Livewire\Admin\Orders;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $paymentStatusFilter = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $selectedOrders = [];
    public $selectAll = false;
    public $showDeleteModal = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'paymentStatusFilter' => ['except' => ''],
        'dateFrom' => ['except' => ''],
        'dateTo' => ['except' => ''],
    ];

    protected $listeners = ['orderUpdated' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        // Initialize with current month if no dates selected
        if (!$this->dateFrom && !$this->dateTo) {
            $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
            $this->dateTo = now()->endOfMonth()->format('Y-m-d');
        }
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function toggleSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedOrders = $this->getQuery()->pluck('id')->toArray();
        } else {
            $this->selectedOrders = [];
        }
    }

    public function updateOrderStatus($orderId, $status)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update(['status' => $status]);
            $this->dispatch('orderUpdated');
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Order status updated successfully!'
            ]);
        }
    }

    public function updatePaymentStatus($orderId, $paymentStatus)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update(['payment_status' => $paymentStatus]);
            $this->dispatch('orderUpdated');
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Payment status updated successfully!'
            ]);
        }
    }

    public function confirmDelete()
    {
        $this->showDeleteModal = true;
    }

    public function deleteSelected()
    {
        foreach ($this->selectedOrders as $orderId) {
            $order = Order::find($orderId);
            if ($order) {
                // Delete order items first
                $order->items()->delete();
                // Delete order
                $order->delete();
            }
        }

        $this->selectedOrders = [];
        $this->selectAll = false;
        $this->showDeleteModal = false;
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Selected orders deleted successfully!'
        ]);
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->statusFilter = '';
        $this->paymentStatusFilter = '';
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->endOfMonth()->format('Y-m-d');
        $this->resetPage();
    }

    public function getStats()
    {
        $query = $this->getBaseQuery();

        return [
            'total' => $query->count(),
            'total_sales' => $query->where('payment_status', 'paid')->sum('total'),
            'pending' => $query->where('status', 'pending')->count(),
            'processing' => $query->where('status', 'processing')->count(),
            'completed' => $query->where('status', 'completed')->count(),
        ];
    }

    private function getBaseQuery()
    {
        return Order::query()
            ->when($this->dateFrom, function ($query) {
                $query->whereDate('created_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                $query->whereDate('created_at', '<=', $this->dateTo);
            });
    }

    public function getQuery()
    {
        return $this->getBaseQuery()
            ->with(['user', 'items'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('order_number', 'like', '%' . $this->search . '%')
                      ->orWhere('shipping_email', 'like', '%' . $this->search . '%')
                      ->orWhere('shipping_phone', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function ($userQuery) {
                          $userQuery->where('name', 'like', '%' . $this->search . '%')
                                   ->orWhere('email', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->paymentStatusFilter, function ($query) {
                $query->where('payment_status', $this->paymentStatusFilter);
            })
            ->orderBy($this->sortField, $this->sortDirection);
    }

    public function render()
    {
        $stats = $this->getStats();
        
        return view('livewire.admin.orders.index', [
            'orders' => $this->getQuery()->paginate(15),
            'stats' => $stats,
        ]);
    }
}