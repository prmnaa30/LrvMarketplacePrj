<x-app-layout>
    <div class="container mx-auto px-4 mt-10 max-w-3xl">
        <h2 class="text-2xl font-bold mb-6">
            {{ 'Edit Product' }}
        </h2>

        <div class="bg-white p-6 rounded-lg shadow">
            <form
                action="{{ route('vendor.products.update', $product->id) }}"
                method="POST" enctype="multipart/form-data">
                @include('vendor.products._form', [
                    'product' => $product
                ])
            </form>
        </div>
    </div>
</x-app-layout>
