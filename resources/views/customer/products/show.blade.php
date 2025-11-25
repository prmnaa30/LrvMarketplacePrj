<x-app-layout>

    <div class="bg-gray-100 py-4">
        <div class="container mx-auto px-4">
            <nav class="text-sm font-medium text-gray-500">
                <a href="{{ url('/') }}" class="hover:text-indigo-600 transition">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('home', ['category_ids[]' => $product->category_id]) }}"
                    class="hover:text-indigo-600 transition">
                    {{ $product->category->name }}
                </a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">{{ $product->product_name }}</span>
            </nav>
        </div>
    </div>

    <div class="container mx-auto px-4 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <div x-data="{
                activeImage: '{{ $product->productImage ? Storage::url($product->productImage->image_path) : 'https://placehold.co/600x600' }}'
            }">
                <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-gray-200 mb-4 border shadow-sm">
                    <img :src="activeImage" alt="{{ $product->product_name }}"
                        class="h-full w-full object-cover object-center group-hover:opacity-75 transition">
                </div>

                @if ($product->images->count() > 0)
                    <div class="grid grid-cols-5 gap-4">
                        <button @click="activeImage = '{{ Storage::url($product->productImage->image_path) }}'"
                            class="aspect-w-1 aspect-h-1 rounded-md overflow-hidden border-2 hover:border-indigo-500 focus:outline-none"
                            :class="activeImage === '{{ Storage::url($product->productImage->image_path) }}' ?
                                'border-indigo-600' : 'border-transparent'">
                            <img src="{{ Storage::url($product->productImage->image_path) }}"
                                class="w-full h-full object-cover">
                        </button>

                        @foreach ($product->images as $img)
                            <button @click="activeImage = '{{ Storage::url($img->path) }}'"
                                class="aspect-w-1 aspect-h-1 rounded-md overflow-hidden border-2 hover:border-indigo-500 focus:outline-none"
                                :class="activeImage === '{{ Storage::url($img->path) }}' ? 'border-indigo-600' :
                                    'border-transparent'">
                                <img src="{{ Storage::url($img->path) }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div x-data="{
                qty: 1,
                maxStock: {{ $product->stock }},
                isWishlisted: {{ $product->is_favorited ? 'true' : 'false' }},
                isLoadingWishlist: false,
                toggleWishlist() {
                    if (this.isLoadingWishlist) return;
                    this.isLoadingWishlist = true;
                    fetch('{{ route('wishlist.toggle', $product->id) }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
                    }).then(res => {
                        if (res.ok) this.isWishlisted = !this.isWishlisted;
                        else window.location.href = '{{ route('login') }}';
                    }).finally(() => this.isLoadingWishlist = false);
                }
            }">

                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->product_name }}</h1>
                <div class="flex items-center text-sm mb-4">
                    <span class="text-gray-500 mr-2">Sold by:</span>
                    <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                        {{ $product->vendor->store_name }}
                    </a>
                </div>

                <div class="flex items-center mb-6">
                    <div class="flex items-center text-yellow-400">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= round($product->reviews_avg_rating))
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-gray-300 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                </svg>
                            @endif
                        @endfor
                    </div>
                    <span class="ml-2 text-sm text-gray-500">
                        {{ number_format($product->reviews_avg_rating ?? 0, 1) }} ({{ $product->reviews_count }}
                        Reviews)
                    </span>
                </div>

                <div class="text-3xl font-bold text-gray-900 mb-6">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>

                <div class="mb-6">
                    @if ($product->stock > 0)
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            In Stock ({{ $product->stock }} available)
                        </span>
                    @else
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            Out of Stock
                        </span>
                    @endif
                </div>

                <p class="text-gray-600 mb-8 leading-relaxed">
                    {{ Str::limit($product->description, 150) }}
                </p>

                @if ($product->stock > 0)
                    <form action="{{ route('cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="flex items-center gap-4 mb-6">
                            <div class="flex items-center border border-gray-300 rounded-md">
                                <button type="button" @click="qty > 1 ? qty-- : null"
                                    class="px-4 py-2 hover:bg-gray-100 text-gray-600 focus:outline-none">-</button>
                                <input type="number" name="qty" x-model="qty"
                                    class="w-16 text-center border-none focus:ring-0 text-gray-900 font-bold p-0 h-10"
                                    readonly>
                                <button type="button" @click="qty < maxStock ? qty++ : null"
                                    class="px-4 py-2 hover:bg-gray-100 text-gray-600 focus:outline-none">+</button>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-700 transition flex justify-center items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Add to Cart
                            </button>

                            <button type="button" @click="toggleWishlist()"
                                class="p-3 rounded-lg border border-gray-300 hover:bg-gray-50 transition"
                                :class="{ 'text-red-500 border-red-200 bg-red-50': isWishlisted, 'text-gray-400': !
                                    isWishlisted }">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8"
                                    :fill="isWishlisted ? 'currentColor' : 'none'" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-16" x-data="{ tab: 'desc' }">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8">
                    <button @click="tab = 'desc'"
                        :class="tab === 'desc' ? 'border-indigo-500 text-indigo-600' :
                            'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-lg">
                        Description
                    </button>
                    <button @click="tab = 'reviews'"
                        :class="tab === 'reviews' ? 'border-indigo-500 text-indigo-600' :
                            'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-lg">
                        Reviews ({{ $product->reviews_count }})
                    </button>
                </nav>
            </div>

            <div x-show="tab === 'desc'" class="py-8 prose max-w-none text-gray-600">
                {!! nl2br(e($product->description)) !!}
            </div>

            <div x-show="tab === 'reviews'" class="py-8">
                @forelse($product->reviews as $review)
                    <div class="flex gap-4 mb-6 border-b border-gray-100 pb-6 last:border-0">
                        <div class="flex-shrink-0">
                            <div
                                class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 font-bold text-xl">
                                {{ substr($review->user->userable->name ?? 'User', 0, 1) }}
                            </div>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">
                                {{ $review->user->userable->name ?? 'Deleted User' }}</h4>

                            <div class="flex items-center gap-2 mb-2">
                                <div class="flex text-yellow-400 text-sm">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                                <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                            </div>

                            <p class="text-gray-600">{{ $review->comment }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 italic">No reviews yet for this product.</p>
                @endforelse
            </div>
        </div>

        <div class="mt-16 border-t pt-10">
            <h2 class="text-2xl font-bold mb-6">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($relatedProducts as $related)
                    <x-product-card :product="$related" />
                @endforeach
            </div>
        </div>

    </div>
</x-app-layout>
