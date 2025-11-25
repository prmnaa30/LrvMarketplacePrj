<x-app-layout>
    <div class="container mx-auto px-4 mt-10">
        <h1 class="text-3xl font-bold mb-6">Shopping Cart</h1>

        @if ($cart->cartItems->count() > 0)
            <div class="flex flex-col md:flex-row gap-6">

                <div class="md:w-3/4 bg-white rounded-lg shadow overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-100 uppercase text-sm text-gray-600">
                            <tr>
                                <th class="px-6 py-3">Product</th>
                                <th class="px-6 py-3 text-center">Quantity</th>
                                <th class="px-6 py-3 text-right">Total</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($cart->cartItems as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="h-16 w-16 bg-gray-200 rounded mr-4"></div>
                                            <div>
                                                <div class="font-bold text-gray-800">{{ $item->product->product_name }}</div>
                                                <div class="text-xs text-gray-500">
                                                    Store: {{ $item->product->vendor->store_name }}
                                                </div>
                                                <div class="text-sm text-gray-600">
                                                    Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                            class="flex justify-center items-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                min="1"
                                                class="w-16 text-center border-gray-300 rounded-md shadow-sm focus:ring-indigo-500"
                                                onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-gray-800">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                    viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="md:w-1/4">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-bold mb-4">Order Summary</h3>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <hr class="my-4">
                        <div class="flex justify-between mb-6 text-xl font-bold">
                            <span>Total</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('checkout.create') }}"
                            class="block w-full bg-indigo-600 text-white text-center py-3 rounded-lg font-bold hover:bg-indigo-700 transition">
                            Proceed to Checkout
                        </a>

                        <a href="{{ url('/') }}"
                            class="block w-full text-center py-3 text-indigo-600 hover:underline mt-2">
                            Continue Shopping
                        </a>
                    </div>
                </div>

            </div>
        @else
            <div class="text-center py-20 bg-white rounded-lg shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-gray-300" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h2 class="text-xl font-medium text-gray-900 mt-4">Your cart is empty</h2>
                <p class="text-gray-500 mb-6">Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ url('/') }}"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-md font-bold hover:bg-indigo-700">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
