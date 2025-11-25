@csrf
<div class="mb-2">
    <x-input-label for="store_name" value="Store Name" />
    <x-text-input id="store_name" name="store_name" class="w-full" required
        value="{{ old('store_name', $vendor->store_name ?? '') }}" />
</div>
<div class="mb-2">
    <x-input-label for="email" value="Email" />
    <x-text-input id="email" name="email" type="email" class="w-full" required
        value="{{ old('phone', $vendor->user->email ?? '') }}" />
</div>
<div class="mb-2">
    <x-input-label for="password" value="Password" />
    <x-text-input id="password" name="password" type="password" class="w-full"
        @if (!$vendor) required @endif />
</div>

<div class="mt-4">
    <a href="{{ route('admin.vendors.index') }}">
        <x-secondary-button>Cancel</x-secondary-button>
    </a>
    <x-primary-button>Create</x-primary-button>
</div>
