<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Profilim</h1>
            <p class="mt-2 text-sm text-gray-600">Hesap bilgilerinizi ve siparişlerinizi yönetin</p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Profile Info -->
            <div class="lg:col-span-1">
                <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-8 text-center">
                        <div class="mx-auto h-24 w-24 rounded-full bg-white flex items-center justify-center shadow-lg mb-4">
                            <span class="text-4xl font-bold text-indigo-600">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-white">{{ auth()->user()->name }}</h2>
                        <p class="text-indigo-100 text-sm">{{ auth()->user()->email }}</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Üyelik Tarihi</label>
                            <p class="mt-1 text-sm text-gray-900">{{ auth()->user()->created_at->format('d.m.Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Toplam Sipariş</label>
                            <p class="mt-1 text-2xl font-bold text-indigo-600">{{ auth()->user()->orders->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders List -->
            <div class="lg:col-span-2">
                <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Son Siparişlerim</h3>
                    </div>
                    <div class="p-6">
                        @if(auth()->user()->orders->count() > 0)
                            <div class="space-y-4">
                                @foreach(auth()->user()->orders()->latest()->take(5)->get() as $order)
                                    <div class="rounded-lg border border-gray-200 p-4 hover:border-indigo-300 transition-colors duration-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $order->order_number }}</p>
                                                <p class="text-sm text-gray-600">{{ $order->created_at->format('d.m.Y H:i') }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-gray-900">₺{{ number_format($order->total_amount, 2, ',', '.') }}</p>
                                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold
                                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm text-gray-600">{{ $order->items->count() }} ürün</p>
                                            <a href="{{ route('orders.show', $order) }}"
                                               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                                Detayları Gör →
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <h3 class="mt-4 text-lg font-semibold text-gray-900">Henüz sipariş yok</h3>
                                <p class="mt-2 text-sm text-gray-600">İlk siparişinizi vererek alışverişe başlayın!</p>
                                <a href="{{ route('products.index') }}"
                                   class="mt-6 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                                    Ürünleri Keşfet
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
