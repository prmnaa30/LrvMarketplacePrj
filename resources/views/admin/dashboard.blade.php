<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container mt-10 ">
        <div class="grid grid-cols-8 gap-2">
            <div class="col-span-6 grid grid-cols-3 gap-2">
                <div class="bg-white p-6 rounded-lg">
                    Total Vendors
                    <p class="text-2xl font-semibold">
                        {{ $totalVendors }}
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg">
                    Total Customers
                    <p class="text-2xl font-semibold">
                        {{ $totalCustomers }}
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg">
                    Total Orders
                    <p class="text-2xl font-semibold">
                        {{ $totalOrders }}
                    </p>
                </div>

                <div class="bg-white col-span-3 p-6 rounded-lg">
                    Total Orders By Status
                    @foreach ($totalOrdersByStatus as $status => $value)
                        <div class="flex justify-between items-center w-56">
                            <p>
                                {{ $status }}
                            </p>
                            <p class="text-2xl font-semibold">
                                {{ $value }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>


            <div class="col-span-2 self-start">
                <x-side-navbar />
            </div>
        </div>
    </div>
</x-app-layout>
