<div>
    <div class="mb-8 rounded-2xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 p-8 text-white shadow-xl">
        <div class="mx-auto max-w-3xl text-center">
            <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">
                Hoş Geldiniz! 🛍️
            </h1>
            <p class="mt-4 text-lg text-indigo-100">
                En kaliteli ürünleri keşfedin ve hemen alışverişe başlayın
            </p>
        </div>
    </div>

    <div class="mb-8 rounded-xl bg-white p-6 shadow-sm border border-gray-200">
        <div class="flex flex-col space-y-4 md:flex-row md:items-center md:justify-between md:space-y-0">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input wire:model.live.debounce.300ms="search"
                           type="text"
                           placeholder="Ürün ara..."
                           class="block w-full rounded-lg border-gray-300 pl-10 pr-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors duration-200">

                    @if($search)
                        <button wire:click="$set('search', '')"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>

            <div class="flex items-center space-x-2">
                <span class="text-sm font-medium text-gray-700">Sırala:</span>
                <div class="flex space-x-2">
                    <button wire:click="sortByColumn('name')"
                            class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-all duration-200 {{ $sortBy === 'name' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        İsim
                        @if($sortBy === 'name')
                            <svg class="ml-1 h-4 w-4 {{ $sortDirection === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                            </svg>
                        @endif
                    </button>
                    <button wire:click="sortByColumn('price')"
                            class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-all duration-200 {{ $sortBy === 'price' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Fiyat
                        @if($sortBy === 'price')
                            <svg class="ml-1 h-4 w-4 {{ $sortDirection === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                            </svg>
                        @endif
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if($products->count() > 0)
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($products as $product)
                <div class="group relative overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <div class="aspect-square w-full overflow-hidden bg-gray-100">
                        <img src="{{ $product->image }}"
                             alt="{{ $product->name }}"
                             class="h-full w-full object-cover object-center transition-transform duration-300 group-hover:scale-110">

                        @if($product->stock_quantity === 0)
                            <div class="absolute top-3 left-3">
                                <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800 shadow-md">
                                    Stokta Yok
                                </span>
                            </div>
                        @elseif($product->isLowStock())
                            <div class="absolute top-3 left-3">
                                <span class="inline-flex items-center rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-800 shadow-md">
                                    Son {{ $product->stock_quantity }} Adet
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 min-h-[3.5rem]">
                            {{ $product->name }}
                        </h3>

                        <p class="text-sm text-gray-600 mb-3 line-clamp-2 min-h-[2.5rem]">
                            {{ $product->description }}
                        </p>

                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-indigo-600">
                                    ₺{{ number_format($product->price, 2, ',', '.') }}
                                </span>
                            </div>

                            @auth
                                @if($product->stock_quantity > 0)
                                    <button wire:click="addToCart({{ $product->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="addToCart({{ $product->id }})"
                                            class="inline-flex items-center rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-4 py-2 text-sm font-semibold text-white shadow-md hover:shadow-lg transition-all duration-200 hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <span wire:loading.remove wire:target="addToCart({{ $product->id }})">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </span>
                                        <span wire:loading wire:target="addToCart({{ $product->id }})">
                                            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </span>
                                    </button>
                                @else
                                    <span class="inline-flex items-center rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-500">
                                        Stokta Yok
                                    </span>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-4 py-2 text-sm font-semibold text-white shadow-md hover:shadow-lg transition-all duration-200 hover:scale-105">
                                    Giriş Yap
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @else
        <div class="rounded-xl bg-white p-12 text-center shadow-sm border border-gray-200">
            <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <h3 class="mt-4 text-lg font-semibold text-gray-900">Ürün Bulunamadı</h3>
            <p class="mt-2 text-sm text-gray-600">
                @if($search)
                    "{{ $search }}" için sonuç bulunamadı. Lütfen farklı bir arama yapın.
                @else
                    Şu anda gösterilecek ürün bulunmuyor.
                @endif
            </p>
            @if($search)
                <button wire:click="$set('search', '')"
                        class="mt-6 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors duration-200">
                    Aramayı Temizle
                </button>
            @endif
        </div>
    @endif
</div>
