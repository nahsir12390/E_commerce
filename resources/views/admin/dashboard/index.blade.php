@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div x-data="dashboard()" x-init="init()" class="space-y-6">
    <!-- Header with Refresh Button -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-600">Welcome back, {{ Auth::user()->name }}! Here's what's happening with your store.</p>
        </div>
        <div class="flex items-center space-x-3">
            <!-- Period Selector -->
            <div class="relative">
                <select x-model="selectedPeriod" @change="updatePeriod()" 
                        class="appearance-none bg-white border border-gray-300 rounded-lg py-2 pl-4 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="year">This Year</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                    </svg>
                </div>
            </div>
            
            <!-- Refresh Button -->
            <button @click="refreshData()" 
                    :disabled="refreshing"
                    class="flex items-center px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <svg :class="{'animate-spin': refreshing}" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span x-text="refreshing ? 'Refreshing...' : 'Refresh'"></span>
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <template x-for="stat in stats" :key="stat.id">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600" x-text="stat.label"></p>
                        <p class="text-2xl font-bold text-gray-900 mt-2" x-text="stat.value"></p>
                        <p class="text-xs text-gray-500 mt-1" x-text="stat.change"></p>
                    </div>
                    <div :class="stat.iconBg" class="p-3 rounded-xl">
                        <svg :class="stat.iconColor" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="stat.icon" />
                        </svg>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Sales Chart -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Sales Overview</h3>
                <div class="flex space-x-2">
                    <button @click="changeChartPeriod('7days')" 
                            :class="chartPeriod === '7days' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1 text-sm rounded-lg transition-colors duration-150">
                        7 Days
                    </button>
                    <button @click="changeChartPeriod('30days')" 
                            :class="chartPeriod === '30days' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1 text-sm rounded-lg transition-colors duration-150">
                        30 Days
                    </button>
                    <button @click="changeChartPeriod('90days')" 
                            :class="chartPeriod === '90days' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1 text-sm rounded-lg transition-colors duration-150">
                        90 Days
                    </button>
                </div>
            </div>
            <div class="h-64">
                <canvas id="salesChart" x-ref="salesChart"></canvas>
            </div>
        </div>

        <!-- Order Status Chart -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Order Status Distribution</h3>
            <div class="h-64">
                <canvas id="orderStatusChart" x-ref="orderStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Data Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                    <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-red-600 hover:text-red-800">
                        View All
                    </a>
                </div>
            </div>
            <div class="divide-y divide-gray-200">
                <template x-for="order in recentOrders" :key="order.id">
                    <div class="px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
                        <div class="flex items-center justify-between">
                            <div>
                                <a :href="`/admin/orders/${order.id}`" 
                                   class="text-sm font-medium text-red-600 hover:text-red-800" x-text="order.order_number"></a>
                                <p class="text-sm text-gray-500 mt-1" x-text="`${order.shipping_first_name} ${order.shipping_last_name}`"></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900" x-text="`₦${formatCurrency(order.total)}`"></p>
                                <span :class="getStatusBadgeClass(order.status)" 
                                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1"
                                      x-text="order.status.charAt(0).toUpperCase() + order.status.slice(1)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Top Selling Products</h3>
                    <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-red-600 hover:text-red-800">
                        View All
                    </a>
                </div>
            </div>
            <div class="divide-y divide-gray-200">
                <template x-for="product in topProducts" :key="product.id">
                    <div class="px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <img :src="product.image_url ? `/storage/${product.image_url}` : 'https://via.placeholder.com/40'" 
                                     alt="Product" class="w-10 h-10 object-cover rounded-lg">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate" x-text="product.name"></p>
                                <p class="text-sm text-gray-500" x-text="`Sold: ${product.total_quantity}`"></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900" x-text="`₦${formatCurrency(product.total_sales)}`"></p>
                                <p class="text-xs text-gray-500" x-text="`₦${formatCurrency(product.price)} each`"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Quick Stats & Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Quick Stats -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 lg:col-span-2">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-600">Avg. Order Value</p>
                    <p class="text-xl font-bold text-gray-900" x-text="`₦${formatCurrency(dashboardData.avg_order_value || 0)}`"></p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-600">Conversion Rate</p>
                    <p class="text-xl font-bold text-gray-900" x-text="`${(dashboardData.conversion_rate || 0).toFixed(1)}%`"></p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-600">Customer Growth</p>
                    <p class="text-xl font-bold text-gray-900" x-text="`+${(dashboardData.customer_growth || 0).toFixed(1)}%`"></p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-600">Inventory Value</p>
                    <p class="text-xl font-bold text-gray-900" x-text="`₦${formatCurrency(dashboardData.inventory_value || 0)}`"></p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 lg:col-span-2">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('admin.products.create') }}" 
                   class="flex flex-col items-center justify-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-150">
                    <svg class="w-8 h-8 text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span class="text-sm font-medium text-gray-900">Add Product</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" 
                   class="flex flex-col items-center justify-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-150">
                    <svg class="w-8 h-8 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium text-gray-900">Process Orders</span>
                </a>
                <a href="{{ route('admin.users.index') }}" 
                   class="flex flex-col items-center justify-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-150">
                    <svg class="w-8 h-8 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0h-15" />
                    </svg>
                    <span class="text-sm font-medium text-gray-900">Manage Customers</span>
                </a>
                <a href="{{ route('admin.reports.sales') }}" 
                   class="flex flex-col items-center justify-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-150">
                    <svg class="w-8 h-8 text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span class="text-sm font-medium text-gray-900">View Reports</span>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function dashboard() {
    return {
        selectedPeriod: 'today',
        chartPeriod: '30days',
        refreshing: false,
        stats: [],
        recentOrders: [],
        topProducts: [],
        orderStatusSummary: [],
        dashboardData: {},
        salesChart: null,
        orderStatusChart: null,
        
        async init() {
            await this.loadData();
            this.initCharts();
            
            // Auto-refresh every 5 minutes
            setInterval(() => {
                if (!document.hidden) {
                    this.refreshData();
                }
            }, 300000);
        },
        
        async loadData() {
            try {
                const timestamp = Date.now();
                const [statsRes, ordersRes, productsRes, statusRes] = await Promise.all([
                    fetch(`/admin/dashboard/stats?period=${this.selectedPeriod}&t=${timestamp}`),
                    fetch(`/admin/dashboard/recent-orders?t=${timestamp}`),
                    fetch(`/admin/dashboard/top-products?t=${timestamp}`),
                    fetch(`/admin/dashboard/order-status-summary?t=${timestamp}`)
                ]);
                
                const [statsData, ordersData, productsData, statusData] = await Promise.all([
                    statsRes.json(),
                    ordersRes.json(),
                    productsRes.json(),
                    statusRes.json()
                ]);
                
                if (statsData.success) {
                    this.dashboardData = statsData.data;
                    this.stats = this.processStats(statsData.data);
                }
                if (ordersData.success) this.recentOrders = ordersData.data;
                if (productsData.success) this.topProducts = productsData.data;
                if (statusData.success) this.orderStatusSummary = statusData.data;
                
            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        },
        
        processStats(data) {
            return [
                {
                    id: 'total_sales',
                    label: 'Total Sales',
                    value: `₦${this.formatCurrency(data.sales_total)}`,
                    change: `+${data.orders_count} orders this ${this.selectedPeriod}`,
                    icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    iconBg: 'bg-red-100',
                    iconColor: 'text-red-600'
                },
                {
                    id: 'total_orders',
                    label: 'Total Orders',
                    value: data.orders_count,
                    change: `${data.avg_order_value} avg. value`,
                    icon: 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
                    iconBg: 'bg-blue-100',
                    iconColor: 'text-blue-600'
                },
                {
                    id: 'total_customers',
                    label: 'Total Customers',
                    value: data.total_customers,
                    change: `+${data.new_customers} new this ${this.selectedPeriod}`,
                    icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
                    iconBg: 'bg-green-100',
                    iconColor: 'text-green-600'
                },
                {
                    id: 'avg_order_value',
                    label: 'Avg. Order Value',
                    value: `₦${this.formatCurrency(data.avg_order_value)}`,
                    change: 'Based on paid orders',
                    icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                    iconBg: 'bg-purple-100',
                    iconColor: 'text-purple-600'
                }
            ];
        },
        
        async updatePeriod() {
            await this.loadData();
        },
        
        async changeChartPeriod(period) {
            this.chartPeriod = period;
            await this.loadChartData();
        },
        
        async loadChartData() {
            try {
                const response = await fetch(`/admin/dashboard/chart-data?period=${this.chartPeriod}`);
                const data = await response.json();
                
                if (data.success && this.salesChart) {
                    this.salesChart.data.labels = data.data.labels;
                    this.salesChart.data.datasets[0].data = data.data.sales;
                    this.salesChart.data.datasets[1].data = data.data.orders;
                    this.salesChart.update();
                }
            } catch (error) {
                console.error('Error loading chart data:', error);
            }
        },
        
        async refreshData() {
            this.refreshing = true;
            
            try {
                // First refresh the cache
                await fetch('/admin/dashboard/refresh-cache', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                // Then load fresh data
                await this.loadData();
                
                if (this.salesChart) this.salesChart.update();
                if (this.orderStatusChart) this.orderStatusChart.update();
                
                this.showNotification('Dashboard data refreshed successfully!', 'success');
            } catch (error) {
                console.error('Error refreshing dashboard:', error);
                this.showNotification('Failed to refresh dashboard data.', 'error');
            } finally {
                this.refreshing = false;
            }
        },
        
        initCharts() {
            // Sales Chart
            const salesCtx = this.$refs.salesChart.getContext('2d');
            this.salesChart = new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [
                        {
                            label: 'Sales (₦)',
                            data: [],
                            borderColor: 'rgb(239, 68, 68)',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Orders',
                            data: [],
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₦' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
            
            // Order Status Chart
            const statusCtx = this.$refs.orderStatusChart.getContext('2d');
            this.orderStatusChart = new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: [],
                    datasets: [{
                        data: [],
                        backgroundColor: [
                            'rgb(239, 68, 68)',    // Red for pending
                            'rgb(59, 130, 246)',   // Blue for processing
                            'rgb(16, 185, 129)',   // Green for completed
                            'rgb(245, 158, 11)',   // Yellow for shipped
                            'rgb(139, 92, 246)',   // Purple for delivered
                            'rgb(107, 114, 128)'   // Gray for cancelled
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        }
                    }
                }
            });
        },
        
        formatCurrency(value) {
            return parseFloat(value).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },
        
        getStatusBadgeClass(status) {
            const classes = {
                pending: 'bg-yellow-100 text-yellow-800',
                processing: 'bg-blue-100 text-blue-800',
                completed: 'bg-green-100 text-green-800',
                shipped: 'bg-purple-100 text-purple-800',
                delivered: 'bg-indigo-100 text-indigo-800',
                cancelled: 'bg-gray-100 text-gray-800'
            };
            return classes[status] || 'bg-gray-100 text-gray-800';
        },
        
        calculateConversionRate() {
            // This is a simplified calculation
            const totalVisitors = 1000; // You would get this from analytics
            const totalOrders = this.stats.find(s => s.id === 'total_orders')?.value || 0;
            return ((totalOrders / totalVisitors) * 100).toFixed(1);
        },
        
        showNotification(message, type = 'info') {
            // Implement notification system
            const event = new CustomEvent('show-notification', {
                detail: { message, type }
            });
            window.dispatchEvent(event);
        }
    }
}
</script>
@endpush
@endsection