<aside class="bg-white overflow-hidden shadow-sm sm:rounded-lg sticky">
    <div class="border-b py-2 w-full">
        <p class="font-semibold text-center">Navigate</p>
    </div>
    <div class="p-2">
        <ul>
            <li class="w-full hover:bg-gray-100 px-1 rounded">
                <a href="{{ route('admin.vendors.index') }}" class="w-full">Vendors</a>
            </li>
            <li class="w-full hover:bg-gray-100 px-1 rounded">
                <a href="{{ route('admin.categories.index') }}">Categories</a>
            </li>
            <li class="w-full hover:bg-gray-100 px-1 rounded">
                <a href="{{ route('admin.products.index') }}">Products</a>
            </li>
            <li class="w-full hover:bg-gray-100 px-1 rounded">
                <a href="{{ route('admin.customers.index') }}">Customers</a>
            </li>
            <li class="w-full hover:bg-gray-100 px-1 rounded">
                <a href="{{ route('admin.orders.index') }}">Orders</a>
            </li>
        </ul>
    </div>
</aside>
