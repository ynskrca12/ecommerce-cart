<div>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Alışveriş Sepetim</h1>
        <p class="mt-2 text-sm text-gray-600">Sepetinizdeki ürünleri gözden geçirin ve siparişinizi tamamlayın</p>
    </div>

    @if($cart && $cart->items->count() > 0)
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="space-y-4">
                    @foreach($cart->items as $item)
                        <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200 transition-all duration-200 hover:shadow-md">
                            <div class="p-6">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <img src="{{ $item->product->image }}"
                                             alt="{{ $item->product->name }}"
                                             class="h-24 w-24 rounded-lg object-cover">
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                            {{ $item->product->name }}
                                        </h3>
                                        <p class="text-sm text-gray-600 line-clamp-2 mb-3">
                                            {{ $item->product->description }}
                                        </p>

                                        @if($item->product->stock_quantity === 0)
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                 Stokta Yok
                                            </span>
                                        @elseif($item->product->stock_quantity < $item->quantity)
                                            <span class="inline-flex items-center rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-800">
                                                 Sadece {{ $item->product->stock_quantity }} adet kaldı
                                            </span>
                                        @elseif($item->product->isLowStock())
                                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                                Stok azalıyor
                                            </span>
                                        @endif

                                        <div class="mt-4 flex items-center space-x-4">
                                            <div class="flex items-center space-x-2">
                                                <button wire:click="decrement({{ $item->id }})"
                                                        wire:loading.attr="disabled"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>

                                                <input type="number"
                                                       wire:model.lazy="items.{{ $item->id }}"
                                                       wire:change="updateQuantity({{ $item->id }}, $event.target.value)"
                                                       min="1"
                                                       max="{{ $item->product->stock_quantity }}"
                                                       class="w-16 rounded-lg border-gray-300 text-center text-sm font-semibold focus:border-indigo-500 focus:ring-indigo-500"
                                                       value="{{ $item->quantity }}">

                                                <button wire:click="increment({{ $item->id }})"
                                                        wire:loading.attr="disabled"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <button wire:click="removeItem({{ $item->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:confirm="Bu ürünü sepetten çıkarmak istediğinize emin misiniz?"
                                                    class="inline-flex items-center text-sm font-medium text-red-600 hover:text-red-800 transition-colors duration-200">
                                                <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Kaldır
                                            </button>
                                        </div>
                                    </div>

                                    <div class="flex flex-col items-end">
                                        <p class="text-lg font-bold text-gray-900">
                                            ₺{{ number_format($item->subtotal(), 2, ',', '.') }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            ₺{{ number_format($item->price, 2, ',', '.') }} / adet
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    <button wire:click="clearCart"
                            wire:loading.attr="disabled"
                            wire:confirm="Sepetinizdeki tüm ürünleri silmek istediğinize emin misiniz?"
                            class="inline-flex items-center text-sm font-medium text-red-600 hover:text-red-800 transition-colors duration-200">
                        <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Sepeti Temizle
                    </button>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24">
                    <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                            <h2 class="text-lg font-semibold text-white">Sipariş Özeti</h2>
                        </div>

                        <div class="p-6 space-y-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Ürün Sayısı</span>
                                <span class="font-semibold text-gray-900">{{ $cart->totalItems() }} adet</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Ara Toplam</span>
                                <span class="font-semibold text-gray-900">₺{{ number_format($cart->totalAmount(), 2, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Kargo</span>
                                <span class="font-semibold text-green-600">Ücretsiz</span>
                            </div>

                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex justify-between">
                                    <span class="text-base font-semibold text-gray-900">Toplam</span>
                                    <span class="text-2xl font-bold text-indigo-600">₺{{ number_format($cart->totalAmount(), 2, ',', '.') }}</span>
                                </div>
                            </div>

                            <a href="{{ route('checkout.index') }}"
                               class="mt-6 block w-full rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-3 text-center text-base font-semibold text-white shadow-md hover:shadow-lg transition-all duration-200 hover:scale-105">
                                Siparişi Tamamla
                            </a>

                            <a href="{{ route('products.index') }}"
                               class="mt-3 block w-full rounded-lg border-2 border-gray-300 px-6 py-3 text-center text-base font-semibold text-gray-700 hover:border-indigo-600 hover:text-indigo-600 transition-colors duration-200">
                                Alışverişe Devam Et
                            </a>
                        </div>
                    </div>

                    <div class="mt-6 rounded-xl bg-gray-50 p-6 border border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">Güvenli Alışveriş</h3>
                        <div class="space-y-2">
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                SSL Sertifikalı
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                Ücretsiz Kargo
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                14 Gün İade
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else

        <div class="rounded-xl bg-white p-12 text-center shadow-sm border border-gray-200">
            <div class="mx-auto w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center mb-6">
                <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Sepetiniz Boş</h3>
            <p class="text-gray-600 mb-8">
                Henüz sepetinize ürün eklemediniz. Harika ürünlerimizi keşfedin!
            </p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-3 text-base font-semibold text-white shadow-md hover:shadow-lg transition-all duration-200 hover:scale-105">
                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Alışverişe Başla
            </a>
        </div>
    @endif
</div>
