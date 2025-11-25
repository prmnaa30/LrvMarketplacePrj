<x-app-layout>
    <div class="container mt-10">
        <h2 class="text-2xl pb-2">Create new vendor</h2>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="w-80">
            @method('POST')
            @include('admin.categories._form', [
                'categoryOptions' => $categoryOptions
            ])
        </form>
    </div>
</x-app-layout>
