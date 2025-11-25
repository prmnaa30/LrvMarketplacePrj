<x-app-layout>
    <div class="container mx-auto px-4 mt-10 max-w-4xl">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">My Orders</h1>

        <div class="space-y-6">
            @forelse ($orders as $order)
                <div
                    class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">

                    <div class="bg-gray-50 px-6 py-4 flex justify-between items-center border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-gray-700">#{{ $order->id }}</span>
                            <span class="text-gray-400">|</span>
                            <span class="text-sm text-gray-500">{{ $order->created_at->format('d M Y') }}</span>

                            {{-- Ambil nama vendor dari item pertama sebagai representasi --}}
                            <span class="text-gray-400">|</span>
                            <span class="text-sm font-medium text-indigo-600">
                                <svg class="w-4 h-4 inline mb-1" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                                {{ $order->orderItems->first()->product->vendor->store_name }}
                            </span>
                        </div>

                        <div>
                            <x-status-badge :status="$order->status" />
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                            <div class="flex-1 space-y-3">
                                @foreach ($order->orderItems->take(2) as $item)
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-gray-200 rounded"></div>
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $item->product->product_name }}</p>
                                            <p class="text-xs text-gray-500">{{ $item->quantity }} x Rp
                                                {{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach

                                @if ($order->orderItems->count() > 2)
                                    <p class="text-xs text-gray-500 italic ml-16">+ {{ $order->orderItems->count() - 2 }}
                                        other items</p>
                                @endif
                            </div>

                            <div class="mt-4 md:mt-0 text-right">
                                <p class="text-xs text-gray-500">Total Amount</p>
                                <p class="text-lg font-bold text-gray-900">Rp
                                    {{ number_format($order->total_price, 0, ',', '.') }}</p>

                                <div class="mt-4 flex gap-2 justify-end">
                                    <a href="{{ route('my-orders.show', $order->id) }}"
                                        class="px-4 py-2 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 transition">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @empty
                <div class="text-center py-12">
                    <h3 class="text-lg font-medium text-gray-900">No orders yet</h3>
                    <p class="text-gray-500 mb-6">Start shopping and fill your cart!</p>
                    <a href="{{ url('/') }}"
                        class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                        Shop Now
                    </a>
                </div>
            @endforelse

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
