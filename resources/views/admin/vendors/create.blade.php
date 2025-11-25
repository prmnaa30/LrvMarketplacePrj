<x-app-layout>
    <div class="container mt-10">
        <h2 class="text-2xl pb-2">Create new vendor</h2>

        <form action="{{ route('admin.vendors.store') }}" method="POST" class="w-80">
            @method('POST')
            @include('admin.vendors._form', [
                'vendor' => $vendor
            ])
        </form>
    </div>
</x-app-layout>
