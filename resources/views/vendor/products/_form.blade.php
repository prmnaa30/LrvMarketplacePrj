@csrf

<div class="mb-4">
    <x-input-label for="product_name" value="Product Name" />
    <x-text-input id="product_name" name="product_name" type="text" class="mt-1 block w-full" :value="old('product_name', $product->product_name ?? '')" required />
    <x-input-error :messages="$errors->get('product_name')" class="mt-2" />
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div>
        <x-input-label for="category_id" value="Category" />
        <select name="category_id" id="category_id"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Select Category</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat['id'] }}" @selected(old('category_id', $product->category_id ?? '') == $cat['id'])>
                    {{ $cat['indented_name'] }} </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select name="status" id="status"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="active" @selected(old('status', $product->status ?? '') == 'active')>Active</option>
            <option value="draft" @selected(old('status', $product->status ?? '') == 'draft')>Draft</option>
            @if (isset($product))
                <option value="out_of_stock" @selected($product->status == 'out_of_stock')>Out of Stock</option>
            @endif
        </select>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div>
        <x-input-label for="price" value="Price (Rp)" />
        <x-text-input id="price" name="price" type="number" class="mt-1 block w-full" :value="old('price', $product->price ?? '')"
            required />
    </div>
    <div>
        <x-input-label for="stock" value="Stock Quantity" />
        <x-text-input id="stock" name="stock" type="number" class="mt-1 block w-full" :value="old('stock', $product->stock ?? '')"
            required />
    </div>
</div>

<div class="mb-4">
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="4"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="mb-6">
    <x-input-label for="image" value="Product Image" />
    <input type="file" name="image" id="image"
        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
    <p class="text-xs text-gray-500 mt-1">PNG, JPG up to 2MB.</p>
</div>

<div class="flex justify-end gap-2">
    <a href="{{ route('vendor.products.index') }}"
        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Cancel</a>
    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
        {{ isset($product) ? 'Update Product' : 'Save Product' }}
    </button>
</div>
