<x-app-layout>
    <div class="container mx-auto px-4 mt-10 max-w-4xl">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Order Detail #{{ $order->id }}</h2>
            <a href="{{ route('vendor.orders.index') }}" class="text-gray-600 hover:text-gray-900">&larr; Back to List</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="md:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 font-bold text-gray-700">
                        Items to Ship
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">quantity</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($order->orderItems as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->product_name }}</div>
                                        <div class="text-xs text-gray-500">Rp
                                            {{ number_format($item->price, 0, ',', '.') }} / pcs</div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm text-gray-900">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="2" class="px-6 py-4 text-right font-bold text-gray-500">Your Total
                                    Income:</td>
                                <td class="px-6 py-4 text-right font-bold text-green-600 text-lg">
                                    Rp {{ number_format($myTotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="space-y-6">

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-gray-500 text-xs font-bold uppercase mb-4">Shipping Info</h3>
                    <div class="mb-4">
                        <p class="font-bold text-gray-900">{{ $order->user->userable->name ?? 'Guest' }}</p>
                        <p class="text-sm text-gray-600">{{ $order->user->email }}</p>
                    </div>
                    <div class="border-t pt-4">
                        <p class="text-sm text-gray-600">
                            {{ $order->user->userable->address ?? 'No address provided' }}
                        </p>
                        <p class="text-sm text-gray-600 mt-2">
                            Tel: {{ $order->user->userable->phone ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-gray-500 text-xs font-bold uppercase mb-4">Update Status</h3>

                    <form action="{{ route('vendor.orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Current Status</label>
                            <x-status-badge :status="$order->status" />
                        </div>

                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Change to</label>
                            <select name="status" id="status"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="Pending" @selected($order->status == 'Pending')>Pending</option>
                                <option value="Shipped" @selected($order->status == 'Shipped')>Shipped</option>
                                <option value="Completed" @selected($order->status == 'Completed')>Completed</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700 transition">
                            Update Status
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
