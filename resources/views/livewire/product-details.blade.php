<div>
    @php
        $images = is_array($product->images) ? $product->images : (is_string($product->images) ? json_decode($product->images, true) : []);
        $images = $images ?? [];
    @endphp
    <style>
        .line-clamp-1 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
        }
        
        .line-clamp-2 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }
        
        .line-clamp-3 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }
    </style>

    <!-- Breadcrumb -->
    <div class="bg-gray-50 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-500">
                            <svg class="flex-shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                            <a href="{{ route('category.show', $product->category->slug) }}" 
                               class="ml-4 text-sm font-medium text-gray-500 hover:text-red-600">
                                {{ $product->category->name }}
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="ml-4 text-sm font-medium text-gray-500">
                                {{ Str::limit($product->name, 30) }}
                            </span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Product Details -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Images -->
            <div>
                <!-- Main Image -->
                <div class="mb-6">
                    <div class="relative rounded-xl overflow-hidden shadow-lg bg-white">
                        @if($images && isset($images[$selectedImage]))
                            <img src="{{ asset('storage/' . $images[$selectedImage]) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-[500px] object-contain bg-gray-50 p-4">
                        @else
                            <div class="w-full h-[500px] bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center p-8">
                                <svg class="w-32 h-32 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                        
                        <!-- Sale Badge -->
                        @if($product->compare_price && $product->compare_price > $product->price)
                            <div class="absolute top-4 left-4 z-10">
                                <span class="px-4 py-2 bg-gradient-to-r from-red-600 to-pink-600 text-white text-sm font-bold rounded-lg shadow-lg">
                                    {{ round((($product->compare_price - $product->price) / $product->compare_price) * 100) }}% OFF
                                </span>
                            </div>
                        @endif
                        
                        <!-- New Badge -->
                        @if($product->created_at->gt(now()->subDays(7)))
                            <div class="absolute top-4 right-4 z-10">
                                <span class="px-4 py-2 bg-green-600 text-white text-sm font-bold rounded-lg shadow-lg">
                                    NEW
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Thumbnail Images -->
                @if($images && count($images) > 1)
                    <div class="flex space-x-3 overflow-x-auto py-2">
                        @foreach($images as $index => $image)
                            <button wire:click="selectImage({{ $index }})"
                                    class="flex-shrink-0 focus:outline-none group">
                                <div class="relative">
                                    <img src="{{ asset('storage/' . $image) }}" 
                                         alt="{{ $product->name }} - Image {{ $index + 1 }}" 
                                         class="w-20 h-20 object-cover rounded-lg border-2 {{ $selectedImage == $index ? 'border-red-500 shadow-md' : 'border-gray-200 group-hover:border-red-300' }} transition-all duration-200">
                                    @if($selectedImage == $index)
                                        <div class="absolute inset-0 bg-red-500/10 rounded-lg"></div>
                                    @endif
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
            
            <!-- Product Info -->
            <div>
                <!-- Product Header -->
                <div class="mb-8">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-3xl lg:text-4xl font-bold text-gray-900">{{ $product->name }}</h1>
                            <div class="mt-2 flex items-center">
                                <a href="{{ route('category.show', $product->category->slug) }}" 
                                   class="text-sm font-medium text-red-600 hover:text-red-800 transition-colors">
                                    {{ $product->category->name }}
                                </a>
                                <span class="mx-3 text-gray-300">•</span>
                                <span class="text-sm {{ $product->quantity > 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                                    {{ $product->quantity > 0 ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Wishlist Button -->
                        <button wire:click="toggleWishlist"
                                wire:loading.attr="disabled"
                                class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center hover:bg-red-50 hover:text-red-600 transition-all duration-300 {{ $wishlistStatus ? 'text-red-600' : 'text-gray-500' }}"
                                title="{{ $wishlistStatus ? 'Remove from wishlist' : 'Add to wishlist' }}">
                            @if($updatingWishlist)
                                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            @else
                                <svg class="w-6 h-6 {{ $wishlistStatus ? 'fill-current' : '' }}" 
                                     stroke="currentColor" 
                                     stroke-width="{{ $wishlistStatus ? '0' : '1.5' }}" 
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" 
                                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            @endif
                        </button>
                    </div>
                    
                    <!-- Ratings -->
                    <div class="mt-4 flex items-center">
                        <div class="flex items-center">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= 4 ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.922-.755 1.688-1.538 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.538-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                        <span class="ml-2 text-sm text-gray-600">(24 reviews)</span>
                        <span class="mx-3 text-gray-300">•</span>
                        <span class="text-sm text-gray-600">SKU: {{ $product->sku ?? 'N/A' }}</span>
                    </div>
                </div>
                
                <!-- Price -->
                <div class="mb-8 p-6 bg-gradient-to-r from-red-50 to-pink-50 rounded-2xl">
                    <div class="flex items-center space-x-4">
                        <p class="text-4xl font-bold text-gray-900">
                            ₦{{ number_format($product->price, 2) }}
                        </p>
                        @if($product->compare_price && $product->compare_price > $product->price)
                            <div>
                                <p class="text-xl text-gray-500 line-through">
                                    ₦{{ number_format($product->compare_price, 2) }}
                                </p>
                                <span class="inline-block mt-1 bg-red-600 text-white text-sm font-bold px-3 py-1 rounded-full">
                                    Save ₦{{ number_format($product->compare_price - $product->price, 2) }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Description -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Product Description</h3>
                    <div class="text-gray-600 leading-relaxed space-y-4">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </div>
                
                <!-- Stock Status -->
                <div class="mb-8">
                    @if($product->quantity > 10)
                        <div class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-lg">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="font-medium">In stock ({{ $product->quantity }} available)</span>
                        </div>
                    @elseif($product->quantity > 0 && $product->quantity <= 10)
                        <div class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 rounded-lg">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span class="font-medium">Low stock (Only {{ $product->quantity }} left!)</span>
                        </div>
                    @else
                        <div class="inline-flex items-center px-4 py-2 bg-red-100 text-red-800 rounded-lg">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                            <span class="font-medium">Out of stock</span>
                        </div>
                    @endif
                </div>
                
                <!-- Cart Controls -->
                <div class="mb-8">
                    @if($product->quantity > 0)
                        @if($this->isInCart())
                            <!-- Already in Cart -->
                            <div class="space-y-4">
                                <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded-xl p-4">
                                    <div class="flex items-center">
                                        <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <div>
                                            <p class="font-medium text-green-800">This item is in your cart</p>
                                            <p class="text-sm text-green-600">Quantity: <span class="font-bold">{{ $this->getCartQuantity() }}</span></p>
                                        </div>
                                    </div>
                                    <button wire:click="removeFromCart"
                                            class="text-sm font-medium text-red-600 hover:text-red-800 transition-colors">
                                        Remove
                                    </button>
                                </div>
                                
                                <!-- Quantity Controls -->
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center border border-red-300 rounded-xl overflow-hidden">
                                        <button wire:click="decrementCartQuantity"
                                                wire:loading.attr="disabled"
                                                class="px-5 py-3 bg-white text-red-600 hover:bg-red-50 transition-colors disabled:opacity-50"
                                                {{ $this->getCartQuantity() <= 1 ? 'disabled' : '' }}>
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                            </svg>
                                        </button>
                                        <span class="px-4 py-2 text-xl font-bold text-red-600 min-w-[60px] text-center">
                                            {{ $this->getCartQuantity() }}
                                        </span>
                                        <button wire:click="incrementCartQuantity"
                                                wire:loading.attr="disabled"
                                                class="px-5 py-3 bg-white text-red-600 hover:bg-red-50 transition-colors disabled:opacity-50"
                                                {{ $this->getCartQuantity() >= $product->quantity ? 'disabled' : '' }}>
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    <a href="{{ route('cart') }}" 
                                       class="flex-1 bg-red-600 text-white py-3 px-6 rounded-xl font-bold hover:bg-red-700 transition-colors text-center">
                                        View Cart
                                    </a>
                                </div>
                            </div>
                        @else
                            <!-- Not in Cart -->
                            <div class="space-y-4">
                                <!-- Quantity Selector -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                                    <div class="flex items-center space-x-4">
                                        <div class="flex items-center border border-gray-300 rounded-xl overflow-hidden">
                                            <button wire:click="decrementQuantity"
                                                    wire:loading.attr="disabled"
                                                    class="px-5 py-3 bg-white text-gray-600 hover:bg-gray-50 transition-colors disabled:opacity-50"
                                                    {{ $quantity <= 1 ? 'disabled' : '' }}>
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                </svg>
                                            </button>
                                            <span class="px-4 py-2 text-xl font-bold text-gray-900 min-w-[60px] text-center">
                                                {{ $quantity }}
                                            </span>
                                            <button wire:click="incrementQuantity"
                                                    wire:loading.attr="disabled"
                                                    class="px-5 py-3 bg-white text-gray-600 hover:bg-gray-50 transition-colors disabled:opacity-50"
                                                    {{ $quantity >= $product->quantity ? 'disabled' : '' }}>
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        <!-- Stock Indicator -->
                                        @if($product->quantity <= 10)
                                            <div class="flex-1">
                                                <div class="flex items-center justify-between text-sm mb-1">
                                                    <span class="text-gray-600">Stock</span>
                                                    <span class="font-medium">{{ $product->quantity }} left</span>
                                                </div>
                                                <div class="w-full bg-gray-200 rounded-full h-2">
                                                    <div class="bg-red-600 h-2 rounded-full" 
                                                         style="width: {{ min(100, ($product->quantity / 10) * 100) }}%"></div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Add to Cart Button -->
                                <button wire:click="addToCart"
                                        wire:loading.attr="disabled"
                                        class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-red-700 hover:to-red-800 transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                                        {{ $addingToCart ? 'disabled' : '' }}>
                                    @if($addingToCart)
                                        <span class="flex items-center justify-center">
                                            <svg class="animate-spin h-6 w-6 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Adding to Cart...
                                        </span>
                                    @else
                                        Add to Cart
                                    @endif
                                </button>
                                
                                <!-- Quick Actions -->
                                <div class="grid grid-cols-2 gap-3">
                                    <a href="{{ route('shop', ['category' => $product->category->slug]) }}" 
                                       class="border-2 border-red-600 text-red-600 py-3 px-4 rounded-xl font-bold text-center hover:bg-red-50 transition-colors">
                                        View Similar
                                    </a>
                                    <a href="{{ route('contact') }}" 
                                       class="border-2 border-gray-300 text-gray-700 py-3 px-4 rounded-xl font-bold text-center hover:bg-gray-50 transition-colors">
                                        Contact Us
                                    </a>
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Out of Stock -->
                        <div class="space-y-4">
                            <button disabled
                                    class="w-full bg-gray-300 text-gray-500 py-4 px-6 rounded-xl font-bold cursor-not-allowed">
                                Out of Stock
                            </button>
                            
                            <!-- Notify When Available -->
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    <div>
                                        <p class="font-medium text-blue-800">Notify me when available</p>
                                        <p class="text-sm text-blue-600">We'll email you when this product is back in stock</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                
                <!-- Product Meta -->
                <div class="border-t border-gray-200 pt-8">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-3">Shipping Info</h4>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Free shipping on orders over ₦20,000
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Nationwide delivery in 3-5 days
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Secure payment with Paystack
                                </li>
                            </ul>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-3">Returns & Support</h4>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    30-day return policy
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Quality guarantee
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    24/7 customer support
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        @if($this->relatedProducts->count() > 0)
            <div class="mt-20">
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <span class="inline-block px-4 py-2 bg-red-100 text-red-700 rounded-full text-sm font-semibold mb-2">
                            Related Items
                        </span>
                        <h2 class="text-3xl font-bold text-gray-900">You May Also Like</h2>
                    </div>
                    <a href="{{ route('shop', ['category' => $product->category->slug]) }}" 
                       class="group inline-flex items-center text-red-600 hover:text-red-800 font-semibold">
                        View All
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($this->relatedProducts as $relatedProduct)
                        @php
                            $cartQuantity = isset($cart[$relatedProduct->id]) 
                                ? $cart[$relatedProduct->id]['quantity'] 
                                : 0;
                            $isInCart = $cartQuantity > 0;
                        @endphp
                        
                        <div class="group relative bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden">
                            <!-- Product Image -->
                            <a href="{{ route('product.show', $relatedProduct->slug) }}" class="block">
                                <div class="relative overflow-hidden">
                                    @if($relatedProduct->images && isset($relatedProduct->images[0]))
                                        <img src="{{ asset('storage/' . $relatedProduct->images[0]) }}" 
                                             alt="{{ $relatedProduct->name }}" 
                                             class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-56 bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center">
                                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                            </a>
                            
                            <!-- Product Info -->
                            <div class="p-5">
                                <div class="mb-3">
                                    <a href="{{ route('product.show', $relatedProduct->slug) }}" 
                                       class="block group">
                                        <h3 class="font-bold text-gray-900 text-lg mb-1 group-hover:text-red-600 transition-colors line-clamp-2">
                                            {{ $relatedProduct->name }}
                                        </h3>
                                        <p class="text-sm text-gray-500">{{ $relatedProduct->category->name }}</p>
                                    </a>
                                </div>
                                
                                <!-- Price -->
                                <div class="mb-4">
                                    <p class="text-xl font-bold text-gray-900">
                                        ₦{{ number_format($relatedProduct->price, 2) }}
                                    </p>
                                    @if($relatedProduct->compare_price && $relatedProduct->compare_price > $relatedProduct->price)
                                        <p class="text-sm text-gray-500 line-through">
                                            ₦{{ number_format($relatedProduct->compare_price, 2) }}
                                        </p>
                                    @endif
                                </div>
                                
                                <!-- Cart Controls -->
                                <div>
                                    @if($isInCart)
                                        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-2">
                                            <div class="flex items-center space-x-2">
                                                <button wire:click="$dispatch('cart-decrement', { productId: {{ $relatedProduct->id }} })"
                                                        class="w-8 h-8 flex items-center justify-center bg-white text-red-600 rounded-lg shadow hover:shadow-md transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                                <span class="text-lg font-bold text-gray-900 w-6 text-center">
                                                    {{ $cartQuantity }}
                                                </span>
                                                <button wire:click="$dispatch('cart-increment', { productId: {{ $relatedProduct->id }} })"
                                                        class="w-8 h-8 flex items-center justify-center bg-red-600 text-white rounded-lg shadow hover:shadow-md hover:bg-red-700 transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <button wire:click="$dispatch('cart-remove', { productId: {{ $relatedProduct->id }} })"
                                                    class="text-sm font-medium text-red-600 hover:text-red-800">
                                                Remove
                                            </button>
                                        </div>
                                    @else
                                        <button wire:click="$dispatch('cart-add', { productId: {{ $relatedProduct->id }} })"
                                                class="w-full bg-red-600 text-white py-2.5 px-4 rounded-lg font-bold hover:bg-red-700 transition-colors">
                                            Add to Cart
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
        <!-- Recently Viewed -->
        @if($this->recentlyViewed->count() > 0)
            <div class="mt-20">
                <h2 class="text-3xl font-bold text-gray-900 mb-10">Recently Viewed</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($this->recentlyViewed as $recentProduct)
                        @php
                            $cartQuantity = isset($cart[$recentProduct->id]) 
                                ? $cart[$recentProduct->id]['quantity'] 
                                : 0;
                            $isInCart = $cartQuantity > 0;
                        @endphp
                        
                        <div class="group relative bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden">
                            <!-- Product Image -->
                            <a href="{{ route('product.show', $recentProduct->slug) }}" class="block">
                                <div class="relative overflow-hidden">
                                    @if($recentProduct->images && isset($recentProduct->images[0]))
                                        <img src="{{ asset('storage/' . $recentProduct->images[0]) }}" 
                                             alt="{{ $recentProduct->name }}" 
                                             class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-56 bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                                            <svg class="w-16 h-16 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                            </a>
                            
                            <!-- Product Info -->
                            <div class="p-5">
                                <div class="mb-3">
                                    <a href="{{ route('product.show', $recentProduct->slug) }}" 
                                       class="block group">
                                        <h3 class="font-bold text-gray-900 text-lg mb-1 group-hover:text-blue-600 transition-colors line-clamp-2">
                                            {{ $recentProduct->name }}
                                        </h3>
                                        <p class="text-sm text-gray-500">{{ $recentProduct->category->name }}</p>
                                    </a>
                                </div>
                                
                                <!-- Price -->
                                <div class="mb-4">
                                    <p class="text-xl font-bold text-gray-900">
                                        ₦{{ number_format($recentProduct->price, 2) }}
                                    </p>
                                </div>
                                
                                <!-- Cart Controls -->
                                <div>
                                    @if($isInCart)
                                        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-2">
                                            <div class="flex items-center space-x-2">
                                                <button wire:click="$dispatch('cart-decrement', { productId: {{ $recentProduct->id }} })"
                                                        class="w-8 h-8 flex items-center justify-center bg-white text-red-600 rounded-lg shadow hover:shadow-md transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                                <span class="text-lg font-bold text-gray-900 w-6 text-center">
                                                    {{ $cartQuantity }}
                                                </span>
                                                <button wire:click="$dispatch('cart-increment', { productId: {{ $recentProduct->id }} })"
                                                        class="w-8 h-8 flex items-center justify-center bg-red-600 text-white rounded-lg shadow hover:shadow-md hover:bg-red-700 transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <button wire:click="$dispatch('cart-remove', { productId: {{ $recentProduct->id }} })"
                                                    class="text-sm font-medium text-red-600 hover:text-red-800">
                                                Remove
                                            </button>
                                        </div>
                                    @else
                                        <button wire:click="$dispatch('cart-add', { productId: {{ $recentProduct->id }} })"
                                                class="w-full bg-red-600 text-white py-2.5 px-4 rounded-lg font-bold hover:bg-red-700 transition-colors">
                                            Add to Cart
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>