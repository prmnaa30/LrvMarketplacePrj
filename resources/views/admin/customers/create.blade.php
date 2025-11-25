<x-app-layout>
    <div class="container mt-10">
        <h2 class="text-2xl pb-2">Create new customer</h2>

        <form action="{{ route('admin.customers.store') }}" method="POST" class="w-80">
            @method('POST')
            @include('admin.customers._form', [
                'customer' => $customer
            ])
        </form>
    </div>
</x-app-layout>
