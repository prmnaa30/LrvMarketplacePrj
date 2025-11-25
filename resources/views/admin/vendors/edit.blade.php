<x-app-layout>
    <div class="container mt-10">
        <h2 class="text-2xl pb-2">Edit vendor</h2>

        <form action="{{ route('admin.vendors.update', $vendor->id) }}" method="POST" class="w-80">
            @method('PUT')
            @include('admin.vendors._form', [
                'vendor' => $vendor,
            ]);
        </form>
    </div>
</x-app-layout>
