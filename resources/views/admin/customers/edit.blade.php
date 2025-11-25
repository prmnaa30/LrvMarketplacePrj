<x-app-layout>
    <div class="container mt-10">
        <h2 class="text-2xl pb-2">Edit customer</h2>

        <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST" class="w-80">
            @method('PUT')
            @include('admin.customers._form', [
                'customer' => $customer,
            ]);
        </form>
    </div>
</x-app-layout>
