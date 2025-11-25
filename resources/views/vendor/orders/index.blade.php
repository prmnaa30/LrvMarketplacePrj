<x-app-layout>
    <div class="container mx-auto px-4 mt-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Incoming Orders</h2>

        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <form method="GET" action="{{ route('vendor.orders.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search Id or Customer Name..." class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="w-full md:w-48">
                    <select name="status" class="w-full border-gray-300 rounded-md shadow-sm"
                        onchange="this.form.submit()">
                        <option value="">All Status</option>
                        @foreach (['Pending', 'Paid', 'Shipped', 'Completed', 'Cancelled'] as $st)
                            <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                                {{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                @if (request()->hasAny(['status', 'search']))
                    <a href="{{ route('vendor.orders.index') }}"
                        class="px-4 py-2 text-gray-600 border border-gray-300 rounded-md hover:bg-gray-50 flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Id</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">My Revenue</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">
                                #{{ $order->id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $order->user->userable->name ?? 'Guest' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $order->orderItems->sum('quantity') }} pcs
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">
                                @php $revenue = $order->orderItems->sum(fn($i) => $i->price * $i->quantity); @endphp
                                Rp {{ number_format($revenue, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-status-badge :status="$order->status" />
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('vendor.orders.show', $order->id) }}"
                                    class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1 rounded">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 border-t border-gray-200">
                {{ $orders->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
