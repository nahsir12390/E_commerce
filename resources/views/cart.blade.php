<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Shopping Cart - {{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}</title>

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
        
        /* Button styles */
        .btn-primary {
            @apply bg-red-600 text-white px-4 py-3 rounded-md font-medium hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors;
        }
        
        .btn-secondary {
            @apply bg-white text-gray-700 border border-gray-300 px-4 py-3 rounded-md font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors;
        }
        
        .btn-danger {
            @apply bg-red-600 text-white px-4 py-3 rounded-md font-medium hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors;
        }
        
        .badge-red {
            @apply bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded;
        }
        
        .badge-green {
            @apply bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded;
        }
        
        .badge-yellow {
            @apply bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded;
        }
        
        .badge-blue {
            @apply bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 h-full">
    <div class="min-h-screen flex flex-col">
        <!-- Top Navigation -->
        <header class="bg-white shadow-sm border-b border-gray-200">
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
                        <a href="{{ route('about') }}" 
                           class="text-gray-700 hover:text-red-600 font-medium {{ request()->routeIs('about') ? 'text-red-600' : '' }}">
                            About
                        </a>
                        <a href="{{ route('contact') }}" 
                           class="text-gray-700 hover:text-red-600 font-medium {{ request()->routeIs('contact') ? 'text-red-600' : '' }}">
                            Contact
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

                        <!-- User Dropdown -->
                        @auth
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" 
                                        class="flex items-center space-x-2 p-2 rounded-md hover:bg-gray-100">
                                    <div class="w-8 h-8 bg-red-100 text-red-600 rounded-full flex items-center justify-center font-semibold">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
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
                                        <a href="{{ route('profile') }}" 
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Profile
                                        </a>
                                        <a href="{{ route('my.orders') }}" 
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            My Orders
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
                        <button @click="mobileMenuOpen = !mobileMenuOpen" 
                                class="md:hidden p-2 rounded-md text-gray-700 hover:text-red-600 hover:bg-gray-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div x-data="{ mobileMenuOpen: false }" class="md:hidden">
                <div x-show="mobileMenuOpen" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute top-16 inset-x-0 bg-white shadow-lg rounded-b-lg border-t border-gray-200 z-20"
                     style="display: none;">
                    <div class="px-4 py-3 space-y-3">
                        <a href="{{ route('home') }}" 
                           class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('home') ? 'text-red-600 bg-red-50' : '' }}">
                            Home
                        </a>
                        <a href="{{ route('shop') }}" 
                           class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('shop') ? 'text-red-600 bg-red-50' : '' }}">
                            Shop
                        </a>
                        <a href="{{ route('about') }}" 
                           class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('about') ? 'text-red-600 bg-red-50' : '' }}">
                            About
                        </a>
                        <a href="{{ route('contact') }}" 
                           class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('contact') ? 'text-red-600 bg-red-50' : '' }}">
                            Contact
                        </a>
                        <a href="{{ route('cart') }}" 
                           class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('cart') ? 'text-red-600 bg-red-50' : '' }}">
                            Cart
                        </a>
                        
                        @auth
                            <a href="{{ route('my.orders') }}" 
                               class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('my.orders*') ? 'text-red-600 bg-red-50' : '' }}">
                                My Orders
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" 
                                   class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium {{ request()->routeIs('admin.*') ? 'text-red-600 bg-red-50' : '' }}">
                                    Admin Dashboard
                                </a>
                            @endif
                            <div class="border-t border-gray-200 pt-3">
                                <div class="px-4 py-2">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile') }}" 
                                   class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium">
                                    Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" 
                                            class="block w-full text-left px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium">
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="border-t border-gray-200 pt-3">
                                <a href="{{ route('login') }}" 
                                   class="block px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-md font-medium">
                                    Login
                                </a>
                                <a href="{{ route('register') }}" 
                                   class="block px-4 py-2 btn-primary text-center">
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

            <!-- Cart Content -->
            @livewire('cart')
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
    
    <!-- Custom Scripts -->
    @stack('scripts')
</body>
</html>