@csrf
<div class="mb-2">
    <x-input-label for="category_name" value="Category Name" />
    <x-text-input id="category_name" name="category_name" class="w-full" required />
</div>
<div class="mb-2">
    <x-input-label for="parent_id" value="Parent Category" />
    <x-select id="parent_id" name="parent_id" class="w-full" required>
        <option value="">Select Category Parent</option>
        @foreach ($categoryOptions as $option)
            <option value="{{ $option['id'] }}" @if (isset($category) && $category->parent_id === $option['id'])
                selected @endif
                >
                {{ $option['indented_name'] }}
            </option>
        @endforeach
    </x-select>
</div>

<div class="mt-4">
    <a href="{{ route('admin.categories.index') }}">
        <x-secondary-button>Cancel</x-secondary-button>
    </a>
    <x-primary-button>Save</x-primary-button>
</div>
