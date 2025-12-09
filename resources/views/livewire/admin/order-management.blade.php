<x-app-layout>
    <div>
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Sipariş Yönetimi</h1>
            <p class="mt-2 text-sm text-gray-600">Tüm siparişleri yönetin ve takip edin</p>
        </div>

        <!-- Filters -->
        <div class="mb-6 rounded-xl bg-white p-6 shadow-sm border border-gray-200">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sipariş Ara</label>
                    <input wire:model.live.debounce.300ms="search"
                           type="text"
                           placeholder="Sipariş no, müşteri adı veya email..."
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Filter Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Durum Filtrele</label>
                    <select wire:model.live="filterStatus"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="all">Tümü</option>
                        <option value="pending">Beklemede</option>
                        <option value="processing">İşleniyor</option>
                        <option value="completed">Tamamlandı</option>
                        <option value="cancelled">İptal Edildi</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sipariş No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Müşteri</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarih</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tutar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ürün</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('orders.show', $order) }}"
                                   class="text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $order->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->user->email }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $order->created_at->format('d.m.Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                ₺{{ number_format($order->total_amount, 2, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $order->items->count() }} ürün
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <select wire:change="updateStatus({{ $order->id }}, $event.target.value)"
                                        class="text-xs font-semibold rounded-full border-0 focus:ring-2 focus:ring-indigo-500
                                        {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' :
                                           ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                           ($order->status === 'processing' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Beklemede</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>İşleniyor</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>İptal</option>
                                </select>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('orders.show', $order) }}"
                                   class="text-indigo-600 hover:text-indigo-900 font-semibold">
                                    Detay
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="mt-4 text-sm font-medium">Sipariş bulunamadı</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-gray-200 bg-white px-6 py-4">
                {{ $orders->links() }}
            </div>
        </div>

        <!-- Order Stats Summary -->
        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-4">
            <div class="rounded-xl bg-yellow-50 p-6 border-2 border-yellow-200">
                <p class="text-sm font-medium text-yellow-800">Beklemede</p>
                <p class="mt-2 text-3xl font-bold text-yellow-900">
                    {{ $orders->where('status', 'pending')->count() }}
                </p>
            </div>
            <div class="rounded-xl bg-blue-50 p-6 border-2 border-blue-200">
                <p class="text-sm font-medium text-blue-800">İşleniyor</p>
                <p class="mt-2 text-3xl font-bold text-blue-900">
                    {{ $orders->where('status', 'processing')->count() }}
                </p>
            </div>
            <div class="rounded-xl bg-green-50 p-6 border-2 border-green-200">
                <p class="text-sm font-medium text-green-800">Tamamlandı</p>
                <p class="mt-2 text-3xl font-bold text-green-900">
                    {{ $orders->where('status', 'completed')->count() }}
                </p>
            </div>
            <div class="rounded-xl bg-red-50 p-6 border-2 border-red-200">
                <p class="text-sm font-medium text-red-800">İptal Edildi</p>
                <p class="mt-2 text-3xl font-bold text-red-900">
                    {{ $orders->where('status', 'cancelled')->count() }}
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
