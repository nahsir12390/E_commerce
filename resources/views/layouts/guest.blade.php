<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Login') - {{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'Laravel')) }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
        
        /* Form styles */
        .form-input {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            width: 100%;
            transition: border-color 0.2s ease-in-out;
        }
        
        .form-input:focus {
            outline: 2px solid transparent;
            outline-offset: 2px;
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }
        
        .form-input-error {
            border-color: #dc2626;
        }
        
        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .form-label {
            color: #374151;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
            display: block;
        }
        
        .form-checkbox {
            border: 1px solid #d1d5db;
            border-radius: 0.25rem;
            color: #dc2626;
        }
        
        /* Auth card styles */
        .auth-card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            padding: 1.5rem;
            width: 100%;
        }
        
        @media (min-width: 640px) {
            .auth-card {
                max-width: 24rem;
            }
        }
        
        /* Logo styling */
        .auth-logo {
            color: #dc2626;
            font-weight: 700;
            font-size: 1.5rem;
            line-height: 2rem;
        }
        
        /* Link styling */
        .auth-link {
            color: #dc2626;
            text-decoration: underline;
            font-size: 0.875rem;
        }
        
        .auth-link:hover {
            color: #b91c1c;
        }
        
        /* Loading spinner */
        .btn-loading {
            opacity: 0.7;
            cursor: wait;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 h-full">
    <div class="min-h-screen flex flex-col">
        <!-- Simple Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="flex items-center">
                            @if(file_exists(public_path('storage/logo.png')))
                                <img src="{{ asset('storage/logo.png') }}" alt="{{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}" class="h-8 w-auto">
                            @else
                                <span class="text-xl font-bold text-red-600">
                                    {{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}
                                </span>
                            @endif
                        </a>
                    </div>

                    <!-- Back to home -->
                    <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-red-600 font-medium">
                        ← Back to Home
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 flex items-center justify-center p-4">
            <!-- Flash Messages -->
            @if (session('success'))
                <div class="fixed top-4 right-4 z-50 w-full max-w-sm">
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
                <div class="fixed top-4 right-4 z-50 w-full max-w-sm">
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
                <div class="fixed top-4 right-4 z-50 w-full max-w-sm">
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

            <!-- Auth Card -->
            <div class="auth-card">
                <!-- Logo in card -->
                <div class="mb-6 text-center">
                    <a href="{{ route('home') }}" class="inline-block">
                        @if(file_exists(public_path('storage/logo.png')))
                            <img src="{{ asset('storage/logo.png') }}" 
                                 alt="{{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}" 
                                 class="h-12 w-auto mx-auto">
                        @else
                            <span class="auth-logo">
                                {{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}
                            </span>
                        @endif
                    </a>
                    <h1 class="mt-4 text-lg font-semibold text-gray-900">
                        @yield('auth-title', 'Welcome Back')
                    </h1>
                    <p class="mt-1 text-sm text-gray-600">
                        @yield('auth-subtitle', 'Sign in to your account')
                    </p>
                </div>

                <!-- Session Status -->
                @if(session('status'))
                    <div class="mb-4 rounded-md bg-blue-50 p-4 border-l-4 border-blue-500">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-blue-800">{{ session('status') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Page Content -->
                {{ $slot }}

                <!-- Footer Links -->
                <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                    @hasSection('auth-footer')
                        @yield('auth-footer')
                    @else
                        <p class="text-sm text-gray-600">
                            © {{ date('Y') }} {{ \App\Helpers\SettingsHelper::get('site_name', config('app.name', 'E-Commerce')) }}. All rights reserved.
                        </p>
                        <div class="mt-2">
                            <a href="{{ route('privacy') }}" class="text-xs text-gray-500 hover:text-red-600">Privacy Policy</a>
                            <span class="mx-2 text-gray-300">•</span>
                            <a href="{{ route('terms') }}" class="text-xs text-gray-500 hover:text-red-600">Terms of Service</a>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Custom Scripts -->
    @stack('scripts')
    
    <script>
        // Auto-hide flash messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const flashMessages = document.querySelectorAll('.fixed.top-4.right-4');
                flashMessages.forEach(function(message) {
                    message.style.opacity = '0';
                    message.style.transition = 'opacity 0.5s ease';
                    setTimeout(function() {
                        message.remove();
                    }, 500);
                });
            }, 5000);
        });
        
        // Prevent duplicate form submissions
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('redirect', ({ url }) => {
                window.location.href = url;
            });
        });
    </script>
</body>
</html>