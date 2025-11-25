<x-app-layout>
    <div class="container mt-10">
        <h2 class="text-2xl pb-2">Products</h2>

        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search product..."
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="w-full md:w-48">
                    <select name="category_id"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        onchange="this.form.submit()">
                        <option value="">Category</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat['id'] }}" {{ request('category_id') == $cat['id'] ? 'selected' : '' }}>
                                {{ $cat['indented_name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full md:w-48">
                    <select name="vendor_id"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        onchange="this.form.submit()">
                        <option value="">Vendor</option>
                        @foreach ($vendors as $vendor)
                            <option value="{{ $vendor->id }}" {{ request('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                {{ $vendor->store_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                    Filter
                </button>

                @if (request()->hasAny(['category_id', 'search', 'vendor_id ']))
                    <a href="{{ route('admin.products.index') }}"
                        class="px-4 py-2 text-gray-600 border border-gray-300 rounded-md hover:bg-gray-50">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden p-2">
            <div class="grid grid-cols-6 gap-2">
                @forelse ($products as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="col-span-6">
                        <p class="text-center">No products...</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-2">
                {{ $products->links() }}
            </div>
        </div>
    </div>


</x-app-layout>
