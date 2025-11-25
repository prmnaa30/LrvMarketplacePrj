<x-app-layout>
    <div class="container mx-auto px-4 mt-20 text-center max-w-2xl">
        <div class="bg-white p-10 rounded-lg shadow-lg">

            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6">
                <svg class="h-12 w-12 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="text-3xl font-bold text-gray-800 mb-2">Thank You!</h1>
            <p class="text-gray-600 mb-6">
                Your order has been placed successfully.
            </p>

            <div class="bg-gray-50 p-4 rounded-md mb-8 text-left">
                <p class="text-sm font-bold text-gray-500 uppercase mb-2">Your Order IDs:</p>
                <ul class="list-disc list-inside">
                    @foreach ($orders as $order)
                        <li class="text-indigo-600 font-bold">
                            Invoice #{{ $order->id }} - Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex justify-center gap-4">
                <a href="{{ route('dashboard') }}"
                    class="px-6 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                    My Dashboard
                </a>
                <a href="{{ route('dashboard') }}"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    View My Orders
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
