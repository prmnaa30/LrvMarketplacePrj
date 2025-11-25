<x-app-layout>
    <div class="container mt-10">
        <h2 class="text-2xl pb-2">Customer List</h2>

        <div class="mb-2">
            <a href="{{ route('admin.customers.create') }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                + Add New Customer
            </a>
        </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            No
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Phone
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Address
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Action
                        </th>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-slate-100 rounded-md">
                                <td class="px-6 py-2 whitespace-nowrap">{{ $loop->iteration }}</td>
                                <td class="px-6 py-2 whitespace-nowrap">{{ $customer->name }}</td>
                                <td class="px-6 py-2 whitespace-nowrap">{{ $customer->phone }}</td>
                                <td class="px-6 py-2 whitespace-nowrap">{{ $customer->address }}</td>
                                <td class="px-6 py-2 whitespace-nowrap flex gap-2">
                                    <a href="{{ route('admin.customers.edit', $customer->id) }}">
                                        <x-primary-button
                                            class="bg-secondary-500 hover:bg-secondary-600">Edit</x-primary-button>
                                    </a>
                                    <div>
                                        <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure want to delete this customer ({{ $customer->name }})')">
                                            @method('DELETE')
                                            @csrf
                                            <x-primary-button type="submit"
                                                class="bg-red-400 hover:bg-red-500">Delete</x-primary-button>
                                        </form>
                                    </div>

                                </td>
                            </tr>
                        @empty
                            <tr class="hover:bg-slate-100 rounded-md">
                                <td colspan="4">No customers...</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-2">
                    {{ $customers->links() }}
                </div>
            </div>
    </div>


</x-app-layout>
