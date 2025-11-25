@csrf
<div class="mb-2">
    <x-input-label for="name" value="Customer Name" />
    <x-text-input id="name" name="name" class="w-full" required />
</div>

<div class="mb-2">
    <x-input-label for="phone" value="Phone" />
    <x-text-input id="phone" name="phone" class="w-full" required />
</div>

<div class="mb-2">
    <x-input-label for="address" value="Address" />
    <x-text-input id="address" name="address" class="w-full" required />
</div>

<div class="mb-2">
    <x-input-label for="email" value="Email" />
    <x-text-input id="email" name="email" class="w-full" required />
</div>

<div class="mb-2">
    <x-input-label for="password" value="Password" />
    <x-text-input id="password" name="password" class="w-full" @if (!$customer) required @endif />
</div>

<div class="mt-4">
    <a href="{{ route('admin.categories.index') }}">
        <x-secondary-button>Cancel</x-secondary-button>
    </a>
    <x-primary-button>Save</x-primary-button>
</div>
