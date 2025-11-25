<x-app-layout>
    <div x-data="{
        showReviewModal: false,
        reviewProductId: null,
        reviewProductName: ''
    }" class="container mx-auto px-4 mt-10 max-w-4xl">

        @foreach ($order->items as $item)
            <div class="flex justify-between items-start mb-6 border-b pb-6 last:border-0 last:pb-0">
                <div class="flex gap-4">
                    <div class="w-16 h-16 bg-gray-200 rounded"></div>
                    <div>
                        <h3 class="font-bold text-gray-800">{{ $item->product->product_name }}</h3>
                        <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp
                            {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="text-right">
                    <p class="font-bold text-gray-900 mb-2">Rp
                        {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>

                    @php
                        $isCompleted = $order->status === 'Completed';
                    @endphp

                    @if ($isCompleted)
                        @can('create', [App\Models\Review::class, $item->product])
                            <button @click="showReviewModal = true; ..."
                                class="text-xs border border-indigo-600 text-indigo-600 px-3 py-1 rounded hover:bg-indigo-50">
                                Write Review
                            </button>
                        @else
                            <span
                                class="text-xs text-green-600 font-bold border border-green-200 bg-green-50 px-3 py-1 rounded">
                                Reviewed ✓
                            </span>
                        @endcan
                    @endif
                </div>
            </div>
        @endforeach
        <x-review-modal />

    </div>
</x-app-layout>
