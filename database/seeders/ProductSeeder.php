<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Electronic devices and gadgets',
                'is_active' => true,
            ],
            [
                'name' => 'Clothing',
                'slug' => 'clothing',
                'description' => 'Fashion and apparel',
                'is_active' => true,
            ],
            [
                'name' => 'Home & Garden',
                'slug' => 'home-garden',
                'description' => 'Home improvement and garden supplies',
                'is_active' => true,
            ],
            [
                'name' => 'Books',
                'slug' => 'books',
                'description' => 'Books and educational materials',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }

        // Get category IDs
        $electronics = Category::where('slug', 'electronics')->first();
        $clothing = Category::where('slug', 'clothing')->first();
        $homeGarden = Category::where('slug', 'home-garden')->first();
        $books = Category::where('slug', 'books')->first();

        // Create products
        $products = [
            [
                'category_id' => $electronics->id,
                'name' => 'iPhone 15 Pro',
                'slug' => Str::slug('iPhone 15 Pro'),
                'description' => 'Latest iPhone with advanced features',
                'price' => 1200000,
                'compare_price' => 1300000,
                'quantity' => 50,
                'images' => ['https://via.placeholder.com/400x400?text=iPhone+15+Pro'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $electronics->id,
                'name' => 'Samsung Galaxy S24',
                'slug' => Str::slug('Samsung Galaxy S24'),
                'description' => 'Android smartphone with great camera',
                'price' => 950000,
                'compare_price' => 1000000,
                'quantity' => 30,
                'images' => ['https://via.placeholder.com/400x400?text=Samsung+Galaxy+S24'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $electronics->id,
                'name' => 'MacBook Pro 16"',
                'slug' => Str::slug('MacBook Pro 16"'),
                'description' => 'Powerful laptop for professionals',
                'price' => 2500000,
                'compare_price' => 2700000,
                'quantity' => 20,
                'images' => ['https://via.placeholder.com/400x400?text=MacBook+Pro'],
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Nike Air Max 270',
                'slug' => Str::slug('Nike Air Max 270'),
                'description' => 'Comfortable running shoes',
                'price' => 45000,
                'compare_price' => 50000,
                'quantity' => 100,
                'images' => ['https://via.placeholder.com/400x400?text=Nike+Air+Max'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Levi\'s 501 Jeans',
                'slug' => Str::slug('Levi\'s 501 Jeans'),
                'description' => 'Classic denim jeans',
                'price' => 25000,
                'compare_price' => 30000,
                'quantity' => 80,
                'images' => ['https://via.placeholder.com/400x400?text=Levis+Jeans'],
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $homeGarden->id,
                'name' => 'Garden Hose 50ft',
                'slug' => Str::slug('Garden Hose 50ft'),
                'description' => 'Durable garden hose for watering plants',
                'price' => 8000,
                'compare_price' => 10000,
                'quantity' => 60,
                'images' => ['https://via.placeholder.com/400x400?text=Garden+Hose'],
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $books->id,
                'name' => 'Laravel: Up & Running',
                'slug' => Str::slug('Laravel: Up & Running'),
                'description' => 'Comprehensive guide to Laravel framework',
                'price' => 15000,
                'compare_price' => 18000,
                'quantity' => 40,
                'images' => ['https://via.placeholder.com/400x400?text=Laravel+Book'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $books->id,
                'name' => 'PHP 8 Programming',
                'slug' => Str::slug('PHP 8 Programming'),
                'description' => 'Learn PHP 8 with practical examples',
                'price' => 12000,
                'compare_price' => 15000,
                'quantity' => 35,
                'images' => ['https://via.placeholder.com/400x400?text=PHP+Book'],
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}
