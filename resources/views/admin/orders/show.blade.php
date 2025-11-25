<x-app-layout>
    <div class="container mt-10">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Order #{{ $order->id }}
            </h1>
            <a href="{{ route('admin.orders.index') }}" class="text-indigo-600 hover:underline">
                &larr; Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 font-bold text-gray-700">
                        Item Pesanan
                    </div>
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 uppercase font-medium text-gray-500">
                            <tr>
                                <th class="px-6 py-3">Produk</th>
                                <th class="px-6 py-3">Vendor</th> <th class="px-6 py-3 text-right">Harga</th>
                                <th class="px-6 py-3 text-center">Quantity</th>
                                <th class="px-6 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($order->orderItems as $item)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $item->product->product_name }}
                                    </td>
                                    <td class="px-6 py-4 text-indigo-600">
                                        {{ $item->product->vendor->store_name }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        {{ $item->formatted_price }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="bg-gray-50 px-6 py-4 text-right">
                        <span class="text-gray-500 mr-4">Grand Total:</span>
                        <span class="text-2xl font-bold text-gray-900">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

            </div>

            <div class="space-y-6">

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-gray-500 text-sm font-bold uppercase mb-2">Status Order</h3>

                    <div class="mb-4">
                        <span class="px-3 py-1 rounded-full text-sm font-bold
                            {{ $order->status == 'Completed' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $order->status == 'Pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $order->status == 'Cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ $order->status }}
                        </span>
                    </div>

                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <label class="block text-sm font-medium text-gray-700 mb-1">Update Status</label>
                        <select name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Paid" {{ $order->status == 'Paid' ? 'selected' : '' }}>Paid</option>
                            <option value="Shipped" {{ $order->status == 'Shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>

                        <button type="submit" class="mt-3 w-full bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-gray-500 text-sm font-bold uppercase mb-4">Informasi Customer</h3>

                    <div class="flex items-center mb-4">
                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                            {{ substr($order->user->email, 0, 1) }}
                        </div>
                        <div class="ml-3">
                            <div class="font-medium text-gray-900">{{ $order->user->userable->name ?? 'Guest' }}</div>
                            <div class="text-sm text-gray-500">{{ $order->user->email }}</div>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h4 class="text-xs font-bold text-gray-400 uppercase">Alamat Pengiriman</h4>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ $order->user->userable->address ?? 'Alamat tidak tersedia' }}<br>
                            Telp: {{ $order->user->userable->phone ?? '-' }}
                        </p>
                    </div>

                    <div class="border-t pt-4 mt-4">
                        <h4 class="text-xs font-bold text-gray-400 uppercase">Tanggal Order</h4>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
