<x-app-layout>
    <div class="container mx-auto px-4 mt-10">
        <div class="flex items-center gap-3 mb-6">
            <h1 class="text-3xl font-bold text-gray-800">My Wishlist</h1>
            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-bold">
                {{ $wishlistProducts->total() }} Items
            </span>
        </div>

        @if ($wishlistProducts->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($wishlistProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $wishlistProducts->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-lg border border-dashed border-gray-300">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900">Your wishlist is empty</h3>
                <p class="mt-1 text-gray-500 mb-6">Save items you love to view them here later.</p>
                <a href="{{ route('home') }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    Discover Products
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
