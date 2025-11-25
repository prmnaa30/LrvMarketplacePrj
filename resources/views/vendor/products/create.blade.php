<x-app-layout>
    <div class="container mx-auto px-4 mt-10 max-w-3xl">
        <h2 class="text-2xl font-bold mb-6">
            {{ 'Add New Product' }}
        </h2>

        <div class="bg-white p-6 rounded-lg shadow">
            <form
                action="{{ route('vendor.products.store') }}"
                method="POST" enctype="multipart/form-data">
                @method('POST')
                @include('vendor.products._form')
            </form>
        </div>
    </div>
</x-app-layout>
