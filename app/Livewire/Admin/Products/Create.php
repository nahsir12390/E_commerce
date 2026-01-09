<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $name;
    public $category_id;
    public $description;
    public $price;
    public $compare_price;
    public $quantity;
    public $sku;
    public $images = [];
    public $is_featured = false;
    public $is_active = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'compare_price' => 'nullable|numeric|min:0',
        'quantity' => 'required|integer|min:0',
        'sku' => 'nullable|string|max:100|unique:products,sku',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        // You can set default values here if needed
    }

    public function save()
    {
        $this->validate();

        // Handle image uploads
        $imagePaths = [];
        foreach ($this->images as $image) {
            $path = $image->store('products', 'public');
            $imagePaths[] = $path;
        }

        $product = Product::create([
            'category_id' => $this->category_id,
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'price' => $this->price,
            'compare_price' => $this->compare_price,
            'quantity' => $this->quantity,
            'sku' => $this->sku ?: 'PROD-' . strtoupper(Str::random(8)),
            'images' => !empty($imagePaths) ? $imagePaths : null,
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
        ]);

        session()->flash('message', 'Product created successfully.');
        
        return redirect()->route('admin.products.index');
    }

    public function removeImage($index)
    {
        unset($this->images[$index]);
        $this->images = array_values($this->images); // Reindex array
    }

    public function render()
    {
        $categories = Category::where('is_active', true)->get();
        
        return view('livewire.admin.products.create', [
            'categories' => $categories,
        ]);
    }
}