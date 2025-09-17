<x-app-layout>
    <div class="py-12 bg-black text-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 text-white">
            <h1 class="text-3xl font-bold mb-6 text-yellow-400">🛒 Your Cart</h1>

            @php $cart = session()->get('cart', []); @endphp

            @if(count($cart) === 0)
                <p class="text-gray-400 text-center">Your cart is empty.</p>
                <div class="text-center mt-6">
                    <a href="{{ route('products.index') }}" class="inline-block bg-yellow-500 text-black px-4 py-2 rounded hover:bg-orange-500 transition">
                        Continue Shopping
                    </a>
                </div>
            @else
                <table class="w-full mb-6 text-left border border-gray-700 text-white">
                    <thead>
                        <tr class="border-b border-gray-700 text-yellow-400">
                            <th class="p-3">Product</th>
                            <th class="p-3">Price</th>
                            <th class="p-3">Quantity</th>
                            <th class="p-3">Subtotal</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($cart as $item)
                            @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                            <tr class="border-b border-gray-700">
                                <td class="p-3 flex items-center gap-3 text-white">
                                    @if($item['image_1'])
                                        <img src="{{ asset($item['image_1']) }}" class="w-16 h-16 object-cover rounded">
                                    @endif
                                    {{ $item['name'] }}
                                </td>
                                <td class="p-3 text-white">${{ number_format($item['price'], 2) }}</td>
                                <td class="p-3 flex items-center gap-2 text-white">
                                    <form action="{{ route('cart.update', $item['id']) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="-1">
                                        <button class="px-2 py-1 bg-gray-700 rounded hover:bg-gray-600 transition text-white">-</button>
                                    </form>
                                    <span>{{ $item['quantity'] }}</span>
                                    <form action="{{ route('cart.update', $item['id']) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button class="px-2 py-1 bg-gray-700 rounded hover:bg-gray-600 transition text-white">+</button>
                                    </form>
                                </td>
                                <td class="p-3 text-white">${{ number_format($subtotal, 2) }}</td>
                                <td class="p-3">
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                        @csrf
                                        <button class="px-3 py-1 bg-red-600 rounded hover:bg-red-500 transition text-white">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="flex justify-between items-center">
                    <div>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button class="px-4 py-2 bg-red-600 rounded hover:bg-red-500 transition text-white">Clear Cart</button>
                        </form>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-bold mb-2 text-yellow-400">Total: ${{ number_format($total, 2) }}</p>
                        <form action="{{ route('orders.checkout') }}" method="POST">
                            @csrf
                            <button class="px-6 py-3 bg-yellow-500 text-black rounded hover:bg-orange-500 transition">Checkout</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>