<div>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Ödeme Sayfası</h1>
        <p class="mt-2 text-sm text-gray-600">Siparişinizi gözden geçirin ve onaylayın</p>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white flex items-center">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Teslimat Bilgileri
                    </h2>
                </div>
                <div class="p-6">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center">
                                <span class="text-lg font-bold text-indigo-600">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ auth()->user()->name }}</h3>
                            <p class="text-sm text-gray-600">{{ auth()->user()->email }}</p>
                            <p class="mt-2 text-sm text-gray-500">
                                <span class="inline-flex items-center text-green-600">
                                    <svg class="mr-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Doğrulanmış Hesap
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white flex items-center">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Sipariş Detayları ({{ $cart->items->count() }} Ürün)
                    </h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($cart->items as $item)
                        <div class="p-6">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <img src="{{ $item->product->image }}"
                                         alt="{{ $item->product->name }}"
                                         class="h-20 w-20 rounded-lg object-cover border border-gray-200">
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base font-semibold text-gray-900">
                                        {{ $item->product->name }}
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-600 line-clamp-1">
                                        {{ $item->product->description }}
                                    </p>
                                    <div class="mt-2 flex items-center space-x-4 text-sm">
                                        <span class="text-gray-600">
                                            Miktar: <span class="font-semibold text-gray-900">{{ $item->quantity }}</span>
                                        </span>
                                        <span class="text-gray-400">•</span>
                                        <span class="text-gray-600">
                                            Birim Fiyat: <span class="font-semibold text-gray-900">₺{{ number_format($item->price, 2, ',', '.') }}</span>
                                        </span>
                                    </div>

                                    @if($item->product->stock_quantity < $item->quantity)
                                        <div class="mt-2">
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                 Yetersiz Stok! Mevcut: {{ $item->product->stock_quantity }} adet
                                            </span>
                                        </div>
                                    @elseif($item->product->isLowStock())
                                        <div class="mt-2">
                                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                                 Son {{ $item->product->stock_quantity }} adet
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-col items-end">
                                    <p class="text-lg font-bold text-gray-900">
                                        ₺{{ number_format($item->subtotal(), 2, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white flex items-center">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        Ödeme Yöntemi
                    </h2>
                </div>
                <div class="p-6">
                    <div class="rounded-lg bg-gradient-to-r from-green-50 to-emerald-50 p-4 border border-green-200">
                        <div class="flex items-center">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <div class="ml-4">
                                <p class="text-sm font-semibold text-gray-900">Kapıda Ödeme</p>
                                <p class="text-xs text-gray-600">Ürün teslim alındığında nakit ödeme</p>
                            </div>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-gray-600">
                        Bu bir demo projedir. Gerçek ödeme işlemi yapılmamaktadır.
                    </p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="sticky top-24 space-y-6">
                <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">Sipariş Özeti</h2>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Ürünler ({{ $cart->totalItems() }})</span>
                            <span class="font-semibold text-gray-900">₺{{ number_format($cart->totalAmount(), 2, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Kargo</span>
                            <span class="font-semibold text-green-600">Ücretsiz</span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">İndirim</span>
                            <span class="font-semibold text-gray-900">₺0,00</span>
                        </div>

                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-base font-semibold text-gray-900">Toplam</span>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-indigo-600">₺{{ number_format($cart->totalAmount(), 2, ',', '.') }}</p>
                                    <p class="text-xs text-gray-500">KDV Dahil</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4">
                            <label class="flex items-start cursor-pointer group">
                                <input type="checkbox"
                                       wire:model="agreedToTerms"
                                       class="mt-1 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">
                                    <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-800">Kullanım şartlarını</a>
                                    ve
                                    <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-800">gizlilik politikasını</a>
                                    okudum ve kabul ediyorum.
                                </span>
                            </label>
                            @error('agreedToTerms')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button wire:click="placeOrder"
                                wire:loading.attr="disabled"
                                :disabled="!$wire.agreedToTerms"
                                class="mt-6 w-full rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4 text-base font-semibold text-white shadow-md hover:shadow-lg transition-all duration-200 hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <span wire:loading.remove wire:target="placeOrder" class="flex items-center justify-center">
                                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Siparişi Onayla
                            </span>
                            <span wire:loading wire:target="placeOrder" class="flex items-center justify-center">
                                <svg class="animate-spin mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                İşleniyor...
                            </span>
                        </button>

                        <a href="{{ route('cart.index') }}"
                           class="mt-3 block w-full rounded-lg border-2 border-gray-300 px-6 py-3 text-center text-base font-semibold text-gray-700 hover:border-indigo-600 hover:text-indigo-600 transition-colors duration-200">
                            Sepete Dön
                        </a>
                    </div>
                </div>

                <div class="rounded-xl bg-gray-50 p-6 border border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        Güvenli Alışveriş Garantisi
                    </h3>
                    <ul class="space-y-2">
                        <li class="flex items-start text-sm text-gray-600">
                            <svg class="mr-2 mt-0.5 h-4 w-4 flex-shrink-0 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            256-bit SSL şifreleme
                        </li>
                        <li class="flex items-start text-sm text-gray-600">
                            <svg class="mr-2 mt-0.5 h-4 w-4 flex-shrink-0 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            PCI DSS uyumlu
                        </li>
                        <li class="flex items-start text-sm text-gray-600">
                            <svg class="mr-2 mt-0.5 h-4 w-4 flex-shrink-0 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            14 gün iade garantisi
                        </li>
                        <li class="flex items-start text-sm text-gray-600">
                            <svg class="mr-2 mt-0.5 h-4 w-4 flex-shrink-0 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            7/24 müşteri desteği
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
