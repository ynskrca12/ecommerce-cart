<x-app-layout>
    <div>
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Yönetim Paneli</h1>
            <p class="mt-2 text-sm text-gray-600">E-Commerce sistem genel görünümü</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <!-- Total Revenue -->
            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-100">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500">Toplam Gelir</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">₺{{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500">Toplam Sipariş</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">{{ $stats['total_orders'] }}</div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Products -->
            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100">
                                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500">Toplam Ürün</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">{{ $stats['total_products'] }}</div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Users -->
            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-100">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500">Toplam Kullanıcı</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">{{ $stats['total_users'] }}</div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today Stats & Alerts -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-8">
            <!-- Today Revenue -->
            <div class="rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 p-6 text-white shadow-lg">
                <h3 class="text-sm font-medium opacity-90">Bugünkü Gelir</h3>
                <p class="mt-2 text-3xl font-bold">₺{{ number_format($stats['today_revenue'], 0, ',', '.') }}</p>
                <p class="mt-2 text-sm opacity-75">{{ $stats['today_orders'] }} sipariş</p>
            </div>

            <!-- Pending Orders -->
            <div class="rounded-xl bg-gradient-to-br from-yellow-500 to-orange-600 p-6 text-white shadow-lg">
                <h3 class="text-sm font-medium opacity-90">Bekleyen Siparişler</h3>
                <p class="mt-2 text-3xl font-bold">{{ $stats['pending_orders'] }}</p>
                <a href="{{ route('admin.orders') }}?filterStatus=pending" class="mt-2 inline-flex text-sm opacity-75 hover:opacity-100">
                    Siparişleri Görüntüle →
                </a>
            </div>

            <!-- Low Stock Alert -->
            <div class="rounded-xl bg-gradient-to-br from-red-500 to-pink-600 p-6 text-white shadow-lg">
                <h3 class="text-sm font-medium opacity-90">Düşük Stok Uyarısı</h3>
                <p class="mt-2 text-3xl font-bold">{{ $stats['low_stock_count'] }}</p>
                <a href="{{ route('admin.products') }}?filterStatus=low_stock" class="mt-2 inline-flex text-sm opacity-75 hover:opacity-100">
                    Ürünleri Görüntüle →
                </a>
            </div>
        </div>

        <!-- Sales Chart -->
        <div class="mb-8">
            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Son 7 Gün Satış Grafiği</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($salesChart as $day)
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700">{{ $day['date'] }}</span>
                                <span class="text-sm font-semibold text-gray-900">
                                    ₺{{ number_format($day['revenue'], 0, ',', '.') }} ({{ $day['orders'] }} sipariş)
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 h-3 rounded-full transition-all duration-500"
                                     style="width: {{ $salesChart->max('revenue') > 0 ? ($day['revenue'] / $salesChart->max('revenue')) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders & Low Stock -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Recent Orders -->
            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Son Siparişler</h2>
                    <a href="{{ route('admin.orders') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                        Tümünü Gör →
                    </a>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($recentOrders as $order)
                    <div class="p-4 hover:bg-gray-50 transition-colors duration-150">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-600">{{ $order->user->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900">₺{{ number_format($order->total_amount, 2, ',', '.') }}</p>
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' :
                                       ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center">
                        <p class="text-gray-500">Henüz sipariş yok</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Low Stock Products -->
            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Düşük Stoklu Ürünler</h2>
                    <a href="{{ route('admin.products') }}?filterStatus=low_stock" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                        Tümünü Gör →
                    </a>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($lowStockProducts as $product)
                    <div class="p-4 hover:bg-gray-50 transition-colors duration-150">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900">{{ $product->name }}</p>
                                <p class="text-xs text-gray-600">₺{{ number_format($product->price, 2, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $product->stock_quantity === 0 ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800' }}">
                                    {{ $product->stock_quantity }} adet
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center">
                        <p class="text-gray-500">Düşük stoklu ürün yok</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
