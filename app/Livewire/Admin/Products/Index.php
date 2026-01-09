<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $statusFilter = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $selectedProducts = [];
    public $selectAll = false;
    public $showDeleteModal = false;

    protected $listeners = ['productUpdated' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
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
            $this->selectedProducts = $this->getQuery()->pluck('id')->toArray();
        } else {
            $this->selectedProducts = [];
        }
    }

    public function toggleProductStatus($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $product->update(['is_active' => !$product->is_active]);
            $this->dispatch('productUpdated');
        }
    }

    public function toggleFeatured($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $product->update(['is_featured' => !$product->is_featured]);
            $this->dispatch('productUpdated');
        }
    }

    public function confirmDelete()
    {
        $this->showDeleteModal = true;
    }

    public function deleteSelected()
    {
        Product::whereIn('id', $this->selectedProducts)->delete();
        $this->selectedProducts = [];
        $this->selectAll = false;
        $this->showDeleteModal = false;
        session()->flash('message', 'Selected products deleted successfully.');
    }

    public function getQuery()
    {
        return Product::query()
            ->with('category')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('sku', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter);
            })
            ->orderBy($this->sortField, $this->sortDirection);
    }

    public function render()
    {
        $categories = Category::where('is_active', true)->get();
        
        return view('livewire.admin.products.index', [
            'products' => $this->getQuery()->paginate(10),
            'categories' => $categories,
        ]);
    }
}