<x-app-layout>
    <div class="max-w-3xl mx-auto">
        <div class="mb-8 text-center">
            <div class="mx-auto w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mb-6 animate-bounce">
                <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Siparişiniz Alındı! 🎉</h1>
            <p class="text-gray-600">Ödeme onayınız başarıyla tamamlandı</p>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-lg border border-gray-200 mb-6">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-white">Sipariş Detayları</h2>
                    <span class="inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-sm font-semibold text-white">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <div class="p-6 space-y-4">
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                    <span class="text-sm text-gray-600">Sipariş Numarası</span>
                    <span class="text-lg font-bold text-gray-900">{{ $order->order_number }}</span>
                </div>

                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                    <span class="text-sm text-gray-600">Sipariş Tarihi</span>
                    <span class="font-semibold text-gray-900">{{ $order->created_at->format('d.m.Y H:i') }}</span>
                </div>

                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                    <span class="text-sm text-gray-600">Müşteri</span>
                    <div class="text-right">
                        <p class="font-semibold text-gray-900">{{ $order->user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $order->user->email }}</p>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4">
                    <span class="text-base font-semibold text-gray-900">Toplam Tutar</span>
                    <span class="text-2xl font-bold text-indigo-600">₺{{ number_format($order->total_amount, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200 mb-6">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Sipariş Kalemleri ({{ $order->items->count() }})</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <img src="{{ $item->product->image }}"
                                     alt="{{ $item->product_name }}"
                                     class="h-16 w-16 rounded-lg object-cover border border-gray-200">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $item->product_name }}</h4>
                                    <p class="text-sm text-gray-600">Miktar: {{ $item->quantity }} × ₺{{ number_format($item->price, 2, ',', '.') }}</p>
                                </div>
                            </div>
                            <span class="font-bold text-gray-900">₺{{ number_format($item->subtotal, 2, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-xl bg-blue-50 p-6 border border-blue-200 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="mr-2 h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Sonraki Adımlar
            </h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-start">
                    <svg class="mr-2 mt-0.5 h-5 w-5 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    Siparişiniz onaylandı ve hazırlanmaya başlandı
                </li>
                <li class="flex items-start">
                    <svg class="mr-2 mt-0.5 h-5 w-5 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    E-posta adresinize sipariş onay maili gönderildi
                </li>
                <li class="flex items-start">
                    <svg class="mr-2 mt-0.5 h-5 w-5 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    Kargoya verildiğinde bilgilendirme mesajı alacaksınız
                </li>
            </ul>
        </div>

        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('products.index') }}"
               class="flex-1 rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-3 text-center text-base font-semibold text-white shadow-md hover:shadow-lg transition-all duration-200 hover:scale-105">
                Alışverişe Devam Et
            </a>
            <a href="{{ route('profile') }}"
               class="flex-1 rounded-lg border-2 border-gray-300 px-6 py-3 text-center text-base font-semibold text-gray-700 hover:border-indigo-600 hover:text-indigo-600 transition-colors duration-200">
                Siparişlerim
            </a>
        </div>
    </div>
</x-app-layout>
