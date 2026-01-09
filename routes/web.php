<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\Admin\{
    DashboardController,
    CategoryController,
    ProductController as AdminProductController,
    OrderController as AdminOrderController,
    UserController as AdminUserController,
    SettingsController
};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/category/{category:slug}', [ShopController::class, 'category'])->name('category.show');
Route::get('/product/{product:slug}', [ShopController::class, 'show'])->name('product.show');

// Order Tracking Routes (PUBLIC - No auth required)
Route::get('/track-order', [OrderTrackingController::class, 'index'])->name('tracking.index');
Route::post('/track-order', [OrderTrackingController::class, 'search'])->name('tracking.search');

// Cart Routes
Route::view('/cart', 'cart')->name('cart');

// Wishlist Routes
Route::view('/wishlist', 'wishlist')->name('wishlist')->middleware('auth');
Route::delete('/wishlist/clear', function () {
    \App\Models\Wishlist::where('user_id', Auth::id())->delete();
    session()->flash('success', 'Wishlist cleared successfully.');
    return redirect()->route('wishlist');
})->name('wishlist.clear')->middleware('auth');

// Checkout Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');
});

// Payment Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/payment/{order}', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payment/verify', [PaymentController::class, 'verify'])->name('payment.verify');
    Route::post('/payment/check-status', [PaymentController::class, 'checkStatus'])->name('payment.check-status');
    Route::post('/payment/{order}', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/payment/{order}/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');
});

// Payment Callback (External) - No auth required for Paystack redirect
Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

// User Orders
Route::get('/my-orders', [OrderController::class, 'index'])->name('my.orders')->middleware('auth');
Route::get('/my-orders/{order}', [OrderController::class, 'show'])->name('my.orders.show')->middleware('auth');

// About/Contact Pages
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/terms', 'terms')->name('terms');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Admin Dashboard (Controller + Livewire)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getSalesChartData'])->name('dashboard.chart-data');
    Route::get('/dashboard/order-status-summary', [DashboardController::class, 'getOrderStatusSummary'])->name('dashboard.order-status-summary');
    Route::get('/dashboard/top-products', [DashboardController::class, 'getTopProducts'])->name('dashboard.top-products');
    Route::get('/dashboard/recent-orders', [DashboardController::class, 'getRecentOrders'])->name('dashboard.recent-orders');
    Route::post('/dashboard/refresh-cache', [DashboardController::class, 'refreshCache'])->name('dashboard.refresh-cache');
    
    // New Modern Dashboard
    Route::get('/dashboard/modern', [DashboardController::class, 'modern'])->name('dashboard.modern');
    
    // Products Management
    Route::get('/products', function () {
        return view('admin.products.index');
    })->name('products.index');
    
    Route::get('/products/create', function () {
        return view('admin.products.create');
    })->name('products.create');
    
    Route::get('/products/{product}/edit', function (\App\Models\Product $product) {
        return view('admin.products.edit', ['product' => $product]);
    })->name('products.edit');
    
    Route::get('/products/{product}', [AdminProductController::class, 'show'])->name('products.show');
    
    // Product API Routes
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/status', [AdminProductController::class, 'updateStatus'])->name('products.status');
    Route::post('/products/{product}/featured', [AdminProductController::class, 'updateFeatured'])->name('products.featured');
    
    // Categories Management
    Route::get('/categories', function () {
        return view('admin.categories.index');
    })->name('categories.index');
    
    Route::get('/categories/create', function () {
        return view('admin.categories.create');
    })->name('categories.create');
    
    Route::get('/categories/{category}/edit', function (\App\Models\Category $category) {
        return view('admin.categories.edit', ['category' => $category]);
    })->name('categories.edit');
    
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
    
    // Category API Routes
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/categories/{category}/status', [CategoryController::class, 'updateStatus'])->name('categories.status');
    
    // Orders Management - Using Livewire Components
    Route::get('/orders', function () {
        return view('admin.orders.index');
    })->name('orders.index');
    
    Route::get('/orders/{order}', function (\App\Models\Order $order) {
        return view('admin.orders.show', ['order' => $order]);
    })->name('orders.show');
    
    Route::get('/orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
    
    // Order API Routes
    Route::put('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status.update');
    Route::post('/orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.payment-status.update');
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/orders/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('/orders/{order}/invoice/download', [AdminOrderController::class, 'downloadInvoice'])->name('orders.invoice.download');
    Route::get('/orders/filter', [AdminOrderController::class, 'filter'])->name('orders.filter');
    
    // Customers Management
    Route::get('/customers', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/customers/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/customers/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::get('/customers/{user}/orders', [AdminUserController::class, 'orders'])->name('users.orders');
    
    // User API Routes
    Route::put('/customers/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/customers/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/customers/{user}/status', [AdminUserController::class, 'toggleStatus'])->name('users.status');
    
    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/settings/general', function () {
        return view('admin.settings.general');
    })->name('settings.general');
    
    Route::get('/settings/payment', function () {
        return view('admin.settings.payment');
    })->name('settings.payment');
    
    Route::get('/settings/shipping', function () {
        return view('admin.settings.shipping');
    })->name('settings.shipping');
    
    // Settings Update Route - ADD THIS
    Route::put('/settings/update', [SettingsController::class, 'update'])->name('settings.update');
    
    // Admin Profile
    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('profile');
    
    // Reports
    Route::get('/reports/sales', function () {
        return view('admin.reports.sales');
    })->name('reports.sales');
    
    Route::get('/reports/products', function () {
        return view('admin.reports.products');
    })->name('reports.products');
});

/*
|--------------------------------------------------------------------------
| General Auth Routes
|--------------------------------------------------------------------------
*/
// Logout route for all authenticated users
 Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/
// Dashboard for regular users (different from admin dashboard)
Route::get('/user-dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('user.dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';