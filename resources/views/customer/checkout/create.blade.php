<x-app-layout>
    <div class="container mx-auto px-4 mt-10">
        <h1 class="text-3xl font-bold mb-6">Checkout</h1>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="flex flex-col md:flex-row gap-6">

                <div class="md:w-2/3 space-y-6">

                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-xl font-bold mb-4 border-b pb-2">Shipping Information</h2>

                        <div class="mb-4">
                            <x-input-label for="name" value="Receiver Name" />
                            <x-text-input id="name" class="block w-full mt-1 bg-gray-100" :value="$user->userable->name"
                                readonly />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="phone" value="Phone Number" />
                            <x-text-input id="phone" name="phone" type="text" class="block w-full mt-1"
                                :value="{{ $user->userable->phone }}"  readonly />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="address" value="Full Address" />
                            <textarea name="address" id="address" rows="3"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500" readonly>{{ $user->userable->address }}</textarea>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-xl font-bold mb-4 border-b pb-2">Order Items</h2>

                        @php
                            $grouped = $cart->items->groupBy(fn($item) => $item->product->vendor->store_name);
                        @endphp

                        @foreach ($grouped as $storeName => $items)
                            <div class="mb-6 last:mb-0">
                                <h3 class="font-bold text-indigo-600 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                    Store: {{ $storeName }}
                                </h3>
                                <div class="border rounded-md divide-y">
                                    @foreach ($items as $item)
                                        <div class="p-3 flex justify-between items-center">
                                            <div class="flex items-center">
                                                <span class="text-gray-600 mr-2">{{ $item->quantity }}x</span>
                                                <span class="font-medium">{{ $item->product->product_name }}</span>
                                            </div>
                                            <div class="text-gray-900 font-bold">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="md:w-1/3">
                    <div class="bg-white p-6 rounded-lg shadow sticky top-4">
                        <h2 class="text-lg font-bold mb-4">Payment Summary</h2>

                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Total Items</span>
                            <span class="font-bold">{{ $cart->cartItems->sum('quantity') }} pcs</span>
                        </div>

                        <div class="flex justify-between mb-6 text-xl font-bold border-t pt-4">
                            <span>Grand Total</span>
                            <span class="text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <div class="mb-4 text-sm text-gray-500 bg-gray-50 p-3 rounded">
                            <p><strong>Payment Method:</strong> Bank Transfer</p>
                            <p class="mt-1">Please transfer to BCA 1234567890 (Marketplace Admin) after clicking
                                Checkout.</p>
                        </div>

                        <button type="submit"
                            class="w-full bg-indigo-600 text-white py-3 rounded-lg font-bold hover:bg-indigo-700 transition shadow-lg">
                            Confirm & Pay
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</x-app-layout>
