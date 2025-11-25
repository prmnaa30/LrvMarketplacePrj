@props(['product'])

<div class="card hover:shadow-lg transition-shadow duration-200 relative bg-white rounded-lg group"
    x-data="{
        isWishlisted: {{ $product->is_favorited ? 'true' : 'false' }},
        isLoading: false,
        toggleWishlist() {
            if (this.isLoading) return;
            this.isLoading = true;
    
            // Panggil Endpoint
            fetch('{{ route('wishlist.toggle', $product->id) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    if (response.ok) {
                        this.isWishlisted = !this.isWishlisted;
                        // Optional: Tampilkan toast sukses kecil
                    } else {
                        // Jika belum login, redirect ke login (opsional)
                        window.location.href = '{{ route('login') }}';
                    }
                })
                .finally(() => this.isLoading = false);
        }
    }">

    <div
        class="absolute top-2 right-2 flex gap-2 z-10 {{ auth()->check() && auth()->user()->role === 'customer' ? 'hidden' : '' }}">
        @can('update', $product)
            <a href="{{ route('vendor.products.edit', $product->id) }}"
                class="bg-yellow-500 hover:bg-yellow-600 p-1 rounded-md text-white shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
            </a>
        @endcan
        @can('delete', $product)
            <form
                action="{{ auth()->user()->role === 'admin'
                    ? route('admin.products.destroy', $product->id)
                    : route('vendor.products.destroy', $product->id) }}"
                method="post" class="flex"
                onsubmit="return confirm('Are you sure want to delete this product ({{ $product->product_name }})')">

                @method('DELETE')

                @csrf

                <button type="submit" class="bg-red-500 hover:bg-red-600 p-1 rounded-md">

                    <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20"
                        viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->

                        <path fill="#ffffff"
                            d="M262.2 48C248.9 48 236.9 56.3 232.2 68.8L216 112L120 112C106.7 112 96 122.7 96 136C96 149.3 106.7 160 120 160L520 160C533.3 160 544 149.3 544 136C544 122.7 533.3 112 520 112L424 112L407.8 68.8C403.1 56.3 391.2 48 377.8 48L262.2 48zM128 208L128 512C128 547.3 156.7 576 192 576L448 576C483.3 576 512 547.3 512 512L512 208L464 208L464 512C464 520.8 456.8 528 448 528L192 528C183.2 528 176 520.8 176 512L176 208L128 208zM288 280C288 266.7 277.3 256 264 256C250.7 256 240 266.7 240 280L240 456C240 469.3 250.7 480 264 480C277.3 480 288 469.3 288 456L288 280zM400 280C400 266.7 389.3 256 376 256C362.7 256 352 266.7 352 280L352 456C352 469.3 362.7 480 376 480C389.3 480 400 469.3 400 456L400 280z" />

                    </svg>

                </button>

            </form>
        @endcan
    </div>

    @if (!auth()->check() || auth()->user()->role === 'customer')
        <button @click="toggleWishlist()"
            class="absolute top-2 left-2 z-10 p-2 rounded-full bg-white/80 hover:bg-white shadow-sm transition transform hover:scale-110"
            :class="{ 'text-red-500': isWishlisted, 'text-gray-400': !isWishlisted }">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" :fill="isWishlisted ? 'currentColor' : 'none'"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
        </button>
    @endif

    <a href="{{ route('products.show', $product->slug) }}"
        class="block w-full overflow-hidden rounded-t-lg h-60 relative group">
        @if ($product->productImage)
            <img src="{{ Storage::url($product->productImage->image_path) }}" alt="{{ $product->product_name }}"
                class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
        @else
            <img src="https://placehold.co/600x500?text=No+Image" alt="No Image" class="object-cover w-full h-full">
        @endif

        @if (!auth()->check() || auth()->user()->role === 'customer')
            <div
                class="absolute inset-x-0 bottom-0 p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex justify-center">
                <form action="{{ route('cart.store') }}" method="POST" class="w-full">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="qty" value="1">

                    <button type="submit"
                        class="w-full bg-white text-gray-900 font-bold py-2 px-4 rounded shadow hover:bg-indigo-600 hover:text-white transition flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Add to Cart
                    </button>
                </form>
            </div>
        @endif
    </a>

    <div class="py-3 px-4 flex flex-col h-28 justify-between">
        <div>
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-indigo-600 transition">
                <h3 class="text-lg font-medium text-[var(--text-primary)] truncate"
                    title="{{ $product->product_name }}">
                    {{ $product->product_name }}
                </h3>
            </a>

            <p class="text-[var(--primary-500)] font-bold mt-1 text-lg">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
        </div>

        <div class="flex justify-between items-center text-sm border-t pt-2 mt-1">
            <div class="flex items-center gap-1">
                <span class="text-yellow-400">★</span>
                <span class="font-medium text-gray-600">
                    {{ number_format($product->reviews_avg_rating ?? 0, 1) }}
                </span>
                <span class="text-xs text-gray-400">({{ $product->reviews_count ?? 0 }})</span>
            </div>

            <div class="text-xs text-gray-500 truncate max-w-[50%]">
                {{ $product->vendor->store_name ?? 'Unknown Store' }}
            </div>
        </div>
    </div>
</div>
