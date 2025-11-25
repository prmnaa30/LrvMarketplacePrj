<x-app-layout>
    <div class="bg-indigo-600 text-white py-12 mb-8">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl font-bold mb-2">Temukan Produk Terbaik</h1>
            <p class="text-indigo-100">Belanja dari ribuan vendor terpercaya di seluruh Indonesia</p>
        </div>
    </div>

    <div class="container mx-auto px-4 pb-12">
        <div class="flex flex-col lg:flex-row gap-8">

            <aside class="w-full lg:w-1/4 space-y-6">

                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-3">Search</h3>
                    <form action="{{ route('home') }}" method="GET">
                        @if (request('category_ids'))
                            @foreach (request('category_ids') as $cid)
                                <input type="hidden" name="category_ids[]" value="{{ $cid }}">
                            @endforeach
                        @endif

                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari laptop, baju..."
                                class="w-full pl-10 pr-4 py-2 border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            <div class="absolute left-3 top-2.5 text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-bold text-gray-800">Categories</h3>
                        @if (request('category_ids'))
                            <a href="{{ route('home') }}" class="text-xs text-red-500 hover:underline">Reset</a>
                        @endif
                    </div>

                    <form action="{{ route('home') }}" method="GET">
                        <input type="hidden" name="search" value="{{ request('search') }}">

                        <div class="space-y-2 max-h-96 overflow-y-auto pr-2 custom-scrollbar">
                            @foreach ($categories as $cat)
                                <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded">
                                    <input type="checkbox" name="category_ids[]" value="{{ $cat['id'] }}"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        {{ in_array($cat['id'], request('category_ids', [])) ? 'checked' : '' }}
                                        onchange="this.form.submit()">
                                    <span class="ml-2 text-sm text-gray-700 {{ $cat['level'] == 0 ? 'font-bold' : '' }}"
                                        style="margin-left: {{ $cat['level'] * 12 }}px">
                                        {{ $cat['indented_name'] }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </form>
                </div>

            </aside>

            <main class="w-full lg:w-3/4">

                <div class="flex justify-between items-center mb-6">
                    <p class="text-gray-600">
                        Showing <span
                            class="font-bold text-gray-900">{{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }}</span>
                        of <span class="font-bold text-gray-900">{{ $products->total() }}</span> products
                    </p>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @forelse ($products as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div
                            class="col-span-full text-center py-20 bg-white rounded-lg border border-dashed border-gray-300">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
                            <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter.</p>
                            <a href="{{ route('home') }}"
                                class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200">
                                Clear Filters
                            </a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $products->withQueryString()->links() }}
                </div>
            </main>

        </div>
    </div>
</x-app-layout>
