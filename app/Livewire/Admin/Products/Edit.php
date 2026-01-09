<?php

namespace App\Livewire\Admin\Products;

use App\Models\Product;
use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public $product;
    public $productId;
    public $name;
    public $category_id;
    public $description;
    public $price;
    public $compare_price;
    public $quantity;
    public $sku;
    public $existingImages = [];
    public $newImages = [];
    public $is_featured = false;
    public $is_active = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'compare_price' => 'nullable|numeric|min:0',
        'quantity' => 'required|integer|min:0',
        'sku' => 'nullable|string|max:100|unique:products,sku,',
        'newImages.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function mount($product)
    {
        $this->product = $product;
        $this->productId = $product->id;
        
        // Set the rules for unique SKU
        $this->rules['sku'] = 'nullable|string|max:100|unique:products,sku,' . $this->productId;
        
        // Load product data
        $this->name = $product->name;
        $this->category_id = $product->category_id;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->compare_price = $product->compare_price;
        $this->quantity = $product->quantity;
        $this->sku = $product->sku;
        $this->existingImages = $product->images ?? [];
        $this->is_featured = $product->is_featured;
        $this->is_active = $product->is_active;
    }

    public function update()
    {
        $this->validate();

        // Combine existing and new images
        $allImages = $this->existingImages;
        
        // Handle new image uploads
        foreach ($this->newImages as $image) {
            $path = $image->store('products', 'public');
            $allImages[] = $path;
        }

        $this->product->update([
            'category_id' => $this->category_id,
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'price' => $this->price,
            'compare_price' => $this->compare_price,
            'quantity' => $this->quantity,
            'sku' => $this->sku,
            'images' => !empty($allImages) ? $allImages : null,
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
        ]);

        session()->flash('message', 'Product updated successfully.');
        
        return redirect()->route('admin.products.index');
    }

    public function removeExistingImage($index)
    {
        // Delete image from storage
        $imagePath = $this->existingImages[$index];
        Storage::disk('public')->delete($imagePath);
        
        // Remove from array
        unset($this->existingImages[$index]);
        $this->existingImages = array_values($this->existingImages);
    }

    public function removeNewImage($index)
    {
        unset($this->newImages[$index]);
        $this->newImages = array_values($this->newImages);
    }

    public function render()
    {
        $categories = Category::where('is_active', true)->get();
        
        return view('livewire.admin.products.edit', [
            'categories' => $categories,
        ]);
    }
}