<div class="relative">
    <a href="{{ route('cart.index') }}"
       class="relative inline-flex items-center justify-center p-2 text-gray-700 hover:text-indigo-600 transition-colors duration-200 group">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>

        @if($itemCount > 0)
            <span class="absolute -top-1 -right-1 inline-flex items-center justify-center h-5 w-5 rounded-full bg-gradient-to-br from-red-500 to-pink-600 text-xs font-bold text-white shadow-lg group-hover:scale-110 transition-transform duration-200">
                {{ $itemCount > 9 ? '9+' : $itemCount }}
            </span>
        @endif
    </a>
</div>
