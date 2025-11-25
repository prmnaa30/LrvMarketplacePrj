<x-app-layout>
    <div class="container mt-10">
        <h2 class="text-2xl pb-2">Vendors List</h2>

        <div class="mb-2">
            <a href="{{ route('admin.vendors.create') }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                + Add New Vendor
            </a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        No
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Store Name
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Action
                    </th>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($vendors as $vendor)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $vendor->store_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap flex gap-2">
                                <a href="{{ route('admin.vendors.edit', $vendor->id) }}">
                                    <x-primary-button
                                        class="bg-[var(--secondary-400)] hover:bg-[var(--secondary-500)]">Edit</x-primary-button>
                                </a>

                                <div>
                                    <form action="{{ route('admin.vendors.destroy', $vendor->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure want to delete this vendor ({{ $vendor->store_name }})')">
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
                            <td colspan="3">No vendors...</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-2">
                {{ $vendors->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
