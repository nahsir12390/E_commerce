<div>
    <!-- Shop Header -->
    <div class="bg-white py-6 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Shop</h1>
                    <p class="mt-2 text-gray-600">Browse our collection of amazing products</p>
                </div>
                
                <!-- Search -->
                <div class="mt-4 md:mt-0">
                    <div class="relative">
                        <input type="text" 
                               wire:model.live.debounce.300ms="search"
                               placeholder="Search products..."
                               class="w-full md:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <div class="absolute left-3 top-2.5">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shop Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar Filters -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <!-- Categories -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Categories</h3>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" 
                                       wire:model.live="category"
                                       value=""
                                       class="h-4 w-4 text-red-600">
                                <span class="ml-2 text-gray-600 hover:text-red-600">All Categories</span>
                            </label>
                            @foreach($categories as $categoryItem)
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" 
                                           wire:model.live="category"
                                           value="{{ $categoryItem->slug }}"
                                           class="h-4 w-4 text-red-600">
                                    <span class="ml-2 text-gray-600 hover:text-red-600">{{ $categoryItem->name }}</span>
                                    <span class="ml-auto text-gray-500 text-sm">({{ $categoryItem->products_count }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Price Range -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Price Range</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">₦{{ number_format($minPrice, 0) }}</span>
                                <span class="text-gray-600">₦{{ number_format($maxPrice, 0) }}</span>
                            </div>
                            <div class="flex space-x-4">
                                <div class="flex-1">
                                    <label class="block text-sm text-gray-600 mb-1">Min</label>
                                    <input type="number" 
                                           wire:model.live.debounce.300ms="minPrice"
                                           min="0"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm text-gray-600 mb-1">Max</label>
                                    <input type="number" 
                                           wire:model.live.debounce.300ms="maxPrice"
                                           min="0"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sort By -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Sort By</h3>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" 
                                       wire:model.live="sortBy"
                                       value="latest"
                                       class="h-4 w-4 text-red-600">
                                <span class="ml-2 text-gray-600 hover:text-red-600">Newest</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" 
                                       wire:model.live="sortBy"
                                       value="popular"
                                       class="h-4 w-4 text-red-600">
                                <span class="ml-2 text-gray-600 hover:text-red-600">Popular</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" 
                                       wire:model.live="sortBy"
                                       value="price_low"
                                       class="h-4 w-4 text-red-600">
                                <span class="ml-2 text-gray-600 hover:text-red-600">Price: Low to High</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" 
                                       wire:model.live="sortBy"
                                       value="price_high"
                                       class="h-4 w-4 text-red-600">
                                <span class="ml-2 text-gray-600 hover:text-red-600">Price: High to Low</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" 
                                       wire:model.live="sortBy"
                                       value="name"
                                       class="h-4 w-4 text-red-600">
                                <span class="ml-2 text-gray-600 hover:text-red-600">Name: A to Z</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Clear Filters -->
                    <button wire:click="clearFilters"
                            class="w-full py-2 px-4 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 hover:text-red-600 transition-colors">
                        Clear All Filters
                    </button>
                </div>
                
                <!-- Cart Summary (Mini) -->
                <div class="mt-6 bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Your Cart</h3>
                    @php
                        $cartCount = 0;
                        $cartTotal = 0;
                        foreach ($cart as $item) {
                            $cartCount += $item['quantity'];
                            $cartTotal += $item['price'] * $item['quantity'];
                        }
                    @endphp
                    
                    @if($cartCount > 0)
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Items:</span>
                                <span class="font-medium">{{ $cartCount }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total:</span>
                                <span class="font-medium">₦{{ number_format($cartTotal, 2) }}</span>
                            </div>
                            <a href="{{ route('cart') }}" 
                               class="block w-full mt-4 bg-red-600 text-white text-center py-2 px-4 rounded-md hover:bg-red-700 transition-colors">
                                View Cart
                            </a>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">Your cart is empty</p>
                        <a href="{{ route('shop') }}" 
                           class="block w-full bg-red-600 text-white text-center py-2 px-4 rounded-md hover:bg-red-700 transition-colors">
                            Start Shopping
                        </a>
                    @endif
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="lg:col-span-3">
                <!-- Results Summary -->
                <div class="mb-6 flex items-center justify-between">
                    <p class="text-gray-600">
                        Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results
                    </p>
                    
                    <!-- Items Per Page -->
                    <div class="flex items-center space-x-2">
                        <span class="text-gray-600">Show:</span>
                        <select wire:model.live="perPage" 
                                class="border border-gray-300 rounded-md px-3 py-1 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            <option value="12">12</option>
                            <option value="24">24</option>
                            <option value="48">48</option>
                        </select>
                    </div>
                </div>
                
                <!-- Products -->
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            @php
                                $cartQuantity = $this->getCartQuantity($product->id);
                                $isInCart = $this->isInCart($product->id);
                                $isInWishlist = $this->isInWishlist($product->id);
                                $isAdding = $this->addingToCart[$product->id] ?? false;
                                $isUpdating = $this->updatingCart[$product->id] ?? false;
                                $isUpdatingWishlist = $this->updatingWishlist[$product->id] ?? false;
                            @endphp
                            
                            <div class="bg-white rounded-lg shadow-sm hover:shadow-lg transition-shadow duration-300 overflow-hidden group">
                                <!-- Product Image -->
                                <div class="relative overflow-hidden">
                                    <a href="{{ route('product.show', $product->slug) }}">
                                        @if($product->images && isset($product->images[0]))
                                            <img src="{{ asset('storage/' . $product->images[0]) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                        
                                        <!-- Sale Badge -->
                                        @if($product->compare_price && $product->compare_price > $product->price)
                                            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">
                                                Sale
                                            </span>
                                        @endif
                                        
                                        <!-- New Badge -->
                                        @if($product->created_at->gt(now()->subDays(7)))
                                            <span class="absolute top-2 right-2 bg-green-600 text-white text-xs font-bold px-2 py-1 rounded">
                                                New
                                            </span>
                                        @endif
                                    </a>
                                    
                                    <!-- Wishlist Button -->
                                    <button wire:click="toggleWishlist({{ $product->id }})"
                                            wire:loading.attr="disabled"
                                            class="absolute top-2 left-2 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg hover:bg-white hover:scale-110 transition-all duration-300"
                                            title="{{ $isInWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}">
                                        @if($isUpdatingWishlist)
                                            <svg class="animate-spin h-5 w-5 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 {{ $isInWishlist ? 'fill-red-600 text-red-600' : 'fill-white text-gray-700' }} group-hover:fill-red-600 group-hover:text-red-600"
                                                 stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        @endif
                                    </button>
                                    
                                    <!-- Quick Actions -->
                                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <div class="flex justify-center space-x-2">
                                            @if($isInCart)
                                                <button class="bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-red-700">
                                                    In Cart
                                                </button>
                                            @else
                                                <button wire:click="addToCart({{ $product->id }})"
                                                        wire:loading.attr="disabled"
                                                        class="bg-white text-gray-900 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-100 disabled:opacity-50"
                                                        @if($isAdding) disabled @endif>
                                                    @if($isAdding)
                                                        <span class="flex items-center justify-center">
                                                            <svg class="animate-spin h-4 w-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                            Adding...
                                                        </span>
                                                    @else
                                                        Add to Cart
                                                    @endif
                                                </button>
                                            @endif
                                            <a href="{{ route('product.show', $product->slug) }}" 
                                               class="bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-red-700">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Product Info -->
                                <div class="p-4">
                                    <!-- Category -->
                                    <div class="mb-2">
                                        <a href="{{ route('category.show', $product->category->slug) }}" 
                                           class="text-xs font-medium text-red-600 hover:text-red-800">
                                            {{ $product->category->name }}
                                        </a>
                                    </div>
                                    
                                    <!-- Product Name -->
                                    <a href="{{ route('product.show', $product->slug) }}" 
                                       class="block">
                                        <h3 class="font-medium text-gray-900 hover:text-red-600 line-clamp-1">
                                            {{ $product->name }}
                                        </h3>
                                    </a>
                                    
                                    <!-- Price -->
                                    <div class="mt-2">
                                        <div class="flex items-center space-x-2">
                                            <p class="text-lg font-bold text-gray-900">
                                                ₦{{ number_format($product->price, 2) }}
                                            </p>
                                            @if($product->compare_price && $product->compare_price > $product->price)
                                                <p class="text-sm text-gray-500 line-through">
                                                    ₦{{ number_format($product->compare_price, 2) }}
                                                </p>
                                                <span class="text-xs text-red-600 font-bold">
                                                    {{ round((($product->compare_price - $product->price) / $product->compare_price) * 100) }}% OFF
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Stock Status -->
                                    @if($product->quantity <= 10 && $product->quantity > 0)
                                        <p class="mt-2 text-xs text-yellow-600">
                                            Only {{ $product->quantity }} left in stock
                                        </p>
                                    @elseif($product->quantity == 0)
                                        <p class="mt-2 text-xs text-red-600">
                                            Out of stock
                                        </p>
                                    @endif
                                    
                                    <!-- Cart Controls -->
                                    <div class="mt-4">
                                        @if($isInCart)
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-2">
                                                    <button wire:click="decrementQuantity({{ $product->id }})"
                                                            wire:loading.attr="disabled"
                                                            class="w-8 h-8 flex items-center justify-center bg-red-100 text-red-600 rounded-full hover:bg-red-200 transition-colors disabled:opacity-50"
                                                            @if($isUpdating) disabled @endif>
                                                        @if($isUpdating)
                                                            <svg class="animate-spin h-4 w-4 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                        @else
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                            </svg>
                                                        @endif
                                                    </button>
                                                    <span class="text-lg font-semibold text-gray-900 w-8 text-center">
                                                        @if($isUpdating)
                                                            <svg class="animate-spin h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                        @else
                                                            {{ $cartQuantity }}
                                                        @endif
                                                    </span>
                                                    <button wire:click="incrementQuantity({{ $product->id }})"
                                                            wire:loading.attr="disabled"
                                                            class="w-8 h-8 flex items-center justify-center bg-red-600 text-white rounded-full hover:bg-red-700 transition-colors disabled:opacity-50"
                                                            @if($isUpdating) disabled @endif>
                                                        @if($isUpdating)
                                                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                        @else
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        @endif
                                                    </button>
                                                </div>
                                                <button wire:click="removeFromCart({{ $product->id }})"
                                                        class="text-sm text-red-600 hover:text-red-800">
                                                    Remove
                                                </button>
                                            </div>
                                        @else
                                            <button wire:click="addToCart({{ $product->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="w-full bg-red-600 text-white py-2 px-4 rounded-md text-sm font-medium hover:bg-red-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                    {{ $product->quantity == 0 ? 'disabled' : '' }}
                                                    @if($isAdding) disabled @endif>
                                                @if($isAdding)
                                                    <span class="flex items-center justify-center">
                                                        <svg class="animate-spin h-4 w-4 mr-1 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                        </svg>
                                                        Adding...
                                                    </span>
                                                @else
                                                    {{ $product->quantity == 0 ? 'Out of Stock' : 'Add to Cart' }}
                                                @endif
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @else
                    <!-- No Results -->
                    <div class="text-center py-16">
                        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">No products found</h3>
                        <p class="mt-2 text-gray-600">Try adjusting your search or filter to find what you're looking for.</p>
                        <div class="mt-6">
                            <button wire:click="clearFilters"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700">
                                Clear Filters
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="bg-gray-50 border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="flex justify-center mb-4">
                        <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Free Shipping</h3>
                    <p class="text-gray-600">Free shipping on orders over ₦20,000</p>
                </div>
                
                <div class="text-center">
                    <div class="flex justify-center mb-4">
                        <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Secure Payment</h3>
                    <p class="text-gray-600">100% secure payment with Paystack</p>
                </div>
                
                <div class="text-center">
                    <div class="flex justify-center mb-4">
                        <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">30-Day Returns</h3>
                    <p class="text-gray-600">Easy returns within 30 days</p>
                </div>
            </div>
        </div>
    </div>
</div>