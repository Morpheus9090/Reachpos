@php
    $totalAmount = 0;
    $totalItems = 0;
@endphp
@if(empty($cart))
    <div class="text-center py-8">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m0 0h9M17 21a2 2 0 100-4 2 2 0 000 4zM9 21a2 2 0 100-4 2 2 0 000 4z"></path>
        </svg>
        <p class="text-gray-500">Your cart is empty</p>
    </div>
@else
    @foreach($cart as $productId => $item)
        @php
            $subtotal = $item['price'] * $item['quantity'];
            $totalAmount += $subtotal;
            $totalItems += $item['quantity'];
        @endphp
        <div class="flex items-center space-x-4 bg-gray-50 p-3 rounded-lg cart-item" data-product-id="{{ $productId }}">
            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                @if($item['image_front'])
                    <img src="{{ asset('storage/' . $item['image_front']) }}" alt="{{ $item['name'] }}" class="w-14 h-14 object-cover rounded-lg">
                @else
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                @endif
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800">{{ $item['name'] }}</h3>
                <p class="text-sm text-gray-500">${{ number_format($item['price'], 2) }} each</p>
                <div class="flex items-center mt-1">
                    <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                    <span class="text-xs text-gray-500">In Stock</span>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-800">${{ number_format($subtotal, 2) }}</p>
                <div class="flex items-center space-x-2 mt-2">
                    <button class="quantity-btn w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-300 transition-colors"
                            data-action="increase" data-product-id="{{ $productId }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                    </button>
                    <span class="font-semibold text-gray-800 min-w-[20px] text-center quantity-display">{{ $item['quantity'] }}</span>
                    <button class="quantity-btn w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-300 transition-colors"
                            data-action="decrease" data-product-id="{{ $productId }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6"/>
                        </svg>
                    </button>
                </div>
                <div class="mt-2 text-xs space-y-1">
                    <form method="POST" action="{{ route('cart.remove', $productId) }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 block">Remove</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endif
