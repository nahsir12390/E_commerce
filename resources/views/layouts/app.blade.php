<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Home') - {{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles

    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom red theme */
        .bg-red-theme { background-color: #dc2626; }
        .text-red-theme { color: #dc2626; }
        .border-red-theme { border-color: #dc2626; }
        .hover\:bg-red-theme:hover { background-color: #dc2626; }
        .hover\:text-red-theme:hover { color: #dc2626; }
        
        /* Button styles - Fixed CSS */
        .btn-primary {
            background-color: #dc2626;
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            transition: background-color 0.2s ease-in-out;
        }
        
        .btn-primary:hover {
            background-color: #b91c1c;
        }
        
        .btn-primary:focus {
            outline: 2px solid transparent;
            outline-offset: 2px;
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.5);
        }
        
        .btn-secondary {
            background-color: white;
            color: #374151;
            border: 1px solid #d1d5db;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            transition: background-color 0.2s ease-in-out;
        }
        
        .btn-secondary:hover {
            background-color: #f9fafb;
        }
        
        .btn-secondary:focus {
            outline: 2px solid transparent;
            outline-offset: 2px;
            box-shadow: 0 0 0 2px rgba(209, 213, 219, 0.5);
        }
        
        .badge-red {
            background-color: #fee2e2;
            color: #991b1b;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
        }
        
        .badge-green {
            background-color: #d1fae5;
            color: #065f46;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
        }
        
        .badge-yellow {
            background-color: #fef3c7;
            color: #92400e;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
        }
        
        .badge-blue {
            background-color: #dbeafe;
            color: #1e40af;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
        }
        
        /* Cart badge */
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc2626;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }
        
        /* Wishlist badge */
        .wishlist-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc2626;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }
        
        /* Quantity controls */
        .quantity-btn {
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #d1d5db;
            background-color: white;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .quantity-btn:hover {
            background-color: #f9fafb;
        }
        
        .quantity-btn.decrement {
            border-radius: 0.375rem 0 0 0.375rem;
            border-right: none;
        }
        
        .quantity-btn.increment {
            border-radius: 0 0.375rem 0.375rem 0;
            border-left: none;
        }
        
        .quantity-input {
            width: 3rem;
            height: 2.5rem;
            text-align: center;
            border: 1px solid #d1d5db;
            border-left: none;
            border-right: none;
            outline: none;
        }
        
        /* Cart controls in product cards */
        .cart-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .cart-quantity {
            font-weight: 600;
            font-size: 1.125rem;
            min-width: 2rem;
            text-align: center;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 h-full">
    <div class="min-h-screen flex flex-col">
        <!-- Top Navigation -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="flex items-center">
                            @if(file_exists(public_path('storage/logo.png')))
                                <img src="{{ asset('storage/logo.png') }}" alt="Logo" class="h-8 w-auto">
                            @else
                                <span class="text-xl font-bold text-red-600">{{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}</span>
                            @endif
                        </a>
                    </div>

                    <!-- Desktop Navigation -->
                    <nav class="hidden md:flex items-center space-x-8">
                        <a href="{{ route('home') }}" 
                           class="text-gray-700 hover:text-red-600 font-medium {{ request()->routeIs('home') ? 'text-red-600' : '' }}">
                            Home
                        </a>
                        <a href="{{ route('shop') }}" 
                           class="text-gray-700 hover:text-red-600 font-medium {{ request()->routeIs('shop') ? 'text-red-600' : '' }}">
                            Shop
                        </a>
                        <a href="{{ route('tracking.index') }}" 
                           class="text-gray-700 hover:text-red-600 font-medium {{ request()->routeIs('tracking.*') ? 'text-red-600' : '' }}">
                            Track Order
                        </a>
                        <a href="{{ route('about') }}" 
                           class="text-gray-700 hover:text-red-600 font-medium {{ request()->routeIs('about') ? 'text-red-600' : '' }}">
                            About
                        </a>
                       
                    </nav>

                    <!-- Right side icons -->
                    <div class="flex items-center space-x-4">
                        <!-- Cart -->
                        <a href="{{ route('cart') }}" class="relative text-gray-700 hover:text-red-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            @livewire('cart-counter')
                        </a>

                        <!-- Wishlist -->
                        @auth
                            <a href="{{ route('wishlist') }}" class="relative text-gray-700 hover:text-red-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                @livewire('wishlist-counter')
                            </a>
                        @endauth

                        <!-- User Dropdown -->
                        @auth
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" 
                                        class="flex items-center space-x-2 p-1 rounded-md hover:bg-gray-100 focus:outline-none">
                                    @if(Auth::user()->profile_photo_path)
                                        <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" 
                                             alt="{{ Auth::user()->name }}"
                                             class="w-8 h-8 rounded-full object-cover border border-red-200">
                                    @else
                                        <div class="w-8 h-8 bg-red-100 text-red-600 rounded-full flex items-center justify-center font-semibold text-sm">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-10"
                                     style="display: none;">
                                    <div class="py-1">
                                        <div class="px-4 py-3 border-b border-gray-200">
                                            <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                            <p class="text-xs text-gray-600 mt-1">{{ Auth::user()->email }}</p>
                                            <div class="grid grid-cols-2 gap-2 mt-3">
                                                <a href="{{ route('my.orders') }}" class="text-center px-2 py-1 bg-red-50 rounded hover:bg-red-100 transition">
                                                    <p class="text-lg font-bold text-red-600">{{ Auth::user()->orders()->count() }}</p>
                                                    <p class="text-xs text-gray-600">Orders</p>
                                                </a>
                                                <a href="{{ route('wishlist') }}" class="text-center px-2 py-1 bg-red-50 rounded hover:bg-red-100 transition">
                                                    <p class="text-lg font-bold text-red-600">{{ Auth::user()->wishlists()->count() }}</p>
                                                    <p class="text-xs text-gray-600">Wishlist</p>
                                                </a>
                                            </div>
                                        </div>
                                        <a href="{{ route('profile') }}" 
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Profile Settings
                                        </a>
                                        <a href="{{ route('my.orders') }}" 
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            My Orders
                                        </a>
                                        <a href="{{ route('wishlist') }}" 
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            My Wishlist
                                        </a>
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('admin.dashboard') }}" 
                                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                Admin Dashboard
                                            </a>
                                        @endif
                                        <div class="border-t border-gray-100"></div>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" 
                                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                Log Out
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('login') }}" 
                                   class="text-gray-700 hover:text-red-600 font-medium">
                                    Login
                                </a>
                                <a href="{{ route('register') }}" 
                                   class="btn-primary text-sm">
                                    Register
                                </a>
                            </div>
                        @endauth
                        
                        <!-- Mobile menu button -->
                       <div x-data="{ mobileMenuOpen: false }" class="md:hidden">
    <!-- Mobile menu button - moved inside the same x-data scope -->
    <button @click="mobileMenuOpen = !mobileMenuOpen" 
            class="md:hidden p-2 rounded-md text-gray-700 hover:text-red-600 hover:bg-gray-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <!-- Mobile menu panel -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         @click.away="mobileMenuOpen = false"
         class="absolute top-16 inset-x-0 bg-white shadow-lg rounded-b-lg border-t border-gray-200 z-20"
         style="display: none;">
        <div class="px-4 py-3 space-y-3">
            <a href="{{ route('home') }}" 
               class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('home') ? 'text-red-600 bg-red-50' : '' }}"
               @click="mobileMenuOpen = false">
                Home
            </a>
            <a href="{{ route('shop') }}" 
               class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('shop') ? 'text-red-600 bg-red-50' : '' }}"
               @click="mobileMenuOpen = false">
                Shop
            </a>
            <a href="{{ route('tracking.index') }}" 
               class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('tracking.*') ? 'text-red-600 bg-red-50' : '' }}"
               @click="mobileMenuOpen = false">
                Track Order
            </a>
                <a href="{{ route('about') }}" 
                   class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('about') ? 'text-red-600 bg-red-50' : '' }}"
                   @click="mobileMenuOpen = false">
                    About
                </a>
            

            <a href="{{ route('cart') }}" 
               class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('cart') ? 'text-red-600 bg-red-50' : '' }}"
               @click="mobileMenuOpen = false">
                Cart
            </a>
            
            @auth
                <a href="{{ route('wishlist') }}" 
                   class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('wishlist') ? 'text-red-600 bg-red-50' : '' }}"
                   @click="mobileMenuOpen = false">
                    Wishlist
                </a>
            
                <a href="{{ route('my.orders') }}" 
                   class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('my.orders*') ? 'text-red-600 bg-red-50' : '' }}"
                   @click="mobileMenuOpen = false">
                    My Orders
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" 
                       class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('admin.*') ? 'text-red-600 bg-red-50' : '' }}"
                       @click="mobileMenuOpen = false">
                        Admin Dashboard
                    </a>
                @endif
                <div class="border-t border-gray-200 pt-3">
                    <div class="px-4 py-2">
                        <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="{{ route('profile') }}" 
                       class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium"
                       @click="mobileMenuOpen = false">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="block w-full text-left px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium"
                                @click="mobileMenuOpen = false">
                            Log Out
                        </button>
                    </form>
                </div>
            @else
                <div class="border-t border-gray-200 pt-3">
                    <a href="{{ route('login') }}" 
                       class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium"
                       @click="mobileMenuOpen = false">
                        Login
                    </a>
                    <a href="{{ route('register') }}" 
                       class="block btn-primary text-center"
                       @click="mobileMenuOpen = false">
                        Register
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <!-- Page Heading -->
            @hasSection('header')
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        @yield('header')
                    </div>
                </header>
            @endif

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="rounded-md bg-green-50 p-4 border-l-4 border-green-500">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="rounded-md bg-red-50 p-4 border-l-4 border-red-500">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="rounded-md bg-red-50 p-4 border-l-4 border-red-500">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">
                                    There {{ $errors->count() > 1 ? 'were' : 'was' }} {{ $errors->count() }} {{ $errors->count() > 1 ? 'errors' : 'error' }} with your submission
                                </h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Livewire Notification -->
            @livewire('notification')

            <!-- Page Content -->
            <div>
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Company Info -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">{{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}</h3>
                        <p class="text-gray-400 text-sm">
                            Your trusted online shopping destination. Quality products at affordable prices.
                        </p>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="{{ route('home') }}" class="hover:text-red-400">Home</a></li>
                            <li><a href="{{ route('shop') }}" class="hover:text-red-400">Shop</a></li>
                            <li><a href="{{ route('about') }}" class="hover:text-red-400">About Us</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-red-400">Contact</a></li>
                            <li><a href="{{ route('privacy') }}" class="hover:text-red-400">Privacy Policy</a></li>
                            <li><a href="{{ route('terms') }}" class="hover:text-red-400">Terms of Service</a></li>
                        </ul>
                    </div>

                    <!-- Contact Info -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Contact Us</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ \App\Models\Setting::where('key', 'site_address')->first()->value ?? '123 Street, City, Country' }}
                            </li>
                            <li class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                {{ \App\Models\Setting::where('key', 'site_phone')->first()->value ?? '+234 800 000 0000' }}
                            </li>
                            <li class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2" />
                                </svg>
                                {{ \App\Models\Setting::where('key', 'site_email')->first()->value ?? 'contact@example.com' }}
                            </li>
                        </ul>
                    </div>

                    <!-- Newsletter -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Newsletter</h3>
                        <p class="text-gray-400 text-sm mb-4">
                            Subscribe to get updates on new arrivals and special offers.
                        </p>
                        <form action="#" method="POST" class="space-y-2">
                            <input type="email" 
                                   placeholder="Your email address" 
                                   class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            <button type="submit" 
                                    class="btn-primary w-full">
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                    <p>&copy; {{ date('Y') }} {{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>

    @livewireScripts
    <!-- Alpine.js for interactive components -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <!-- Cart functionality script -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            // Listen for cart events from related products
            window.addEventListener('cart-add', (event) => {
                const { productId } = event.detail;
                Livewire.dispatch('add-to-cart', { productId });
            });

            window.addEventListener('cart-increment', (event) => {
                const { productId } = event.detail;
                Livewire.dispatch('increment-quantity', { productId });
            });

            window.addEventListener('cart-decrement', (event) => {
                const { productId } = event.detail;
                Livewire.dispatch('decrement-quantity', { productId });
            });

            window.addEventListener('cart-remove', (event) => {
                const { productId } = event.detail;
                Livewire.dispatch('remove-from-cart', { productId });
            });
        });
    </script>
    
    <script>
    document.addEventListener('livewire:initialized', () => {
        // Listen for cart events from related products
        Livewire.on('cart-add', (event) => {
            const { productId } = event.detail;
            Livewire.dispatch('cart-add', { productId });
        });

        Livewire.on('cart-increment', (event) => {
            const { productId } = event.detail;
            Livewire.dispatch('cart-increment', { productId });
        });

        Livewire.on('cart-decrement', (event) => {
            const { productId } = event.detail;
            Livewire.dispatch('cart-decrement', { productId });
        });

        Livewire.on('cart-remove', (event) => {
            const { productId } = event.detail;
            Livewire.dispatch('cart-remove', { productId });
        });
        
        // Handle cart updated events
        Livewire.on('cartUpdated', () => {
            // Dispatch event to update cart counter
            Livewire.dispatch('cart-updated');
        });
    });
    </script>
    
    <script>
    document.addEventListener('livewire:initialized', () => {
        // Listen for wishlist events from product cards
        window.addEventListener('toggleWishlist', (event) => {
            const { productId } = event.detail;
            Livewire.dispatch('toggleWishlist', { productId });
        });
        
        // Listen for wishlist updated events
        Livewire.on('wishlist-updated', () => {
            // This will trigger the wishlist-counter to update
            Livewire.dispatch('refresh-wishlist');
        });
    });
    </script>
    
    <!-- Custom Scripts -->
    @stack('scripts')
</body>
</html>