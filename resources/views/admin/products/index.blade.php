<x-app-layout>
    <div class="min-h-screen bg-black/5 py-8 px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <br>
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-3xl font-light text-yellow-400 tracking-wide">Product Management</h1>
                    <p class="text-yellow-200 text-sm mt-2">Manage your product inventory with elegance</p>
                </div>
                <a href="{{ route('admin.products.create') }}" class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-black px-6 py-3 text-sm font-light tracking-wide hover:from-yellow-600 hover:to-yellow-700 transition-all duration-200 shadow-md hover:shadow-lg rounded-sm flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Add New Product
                </a>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                <div class="bg-black/90 border border-yellow-600 rounded-md shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300 relative">
                    <div class="h-48 w-full overflow-hidden">
                        @if($product->image_1)
                            <img src="{{ asset('storage/products/' . $product->image_1) }}" alt="{{ $product->name }}" class="h-full w-full object-cover hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="h-full w-full bg-black/30 flex items-center justify-center text-yellow-500">
                                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-4 flex flex-col gap-2">
                        <h2 class="text-yellow-300 font-medium text-lg">{{ $product->name }}</h2>
                        <p class="text-yellow-400 text-sm">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        <p class="text-yellow-300 font-semibold text-md">${{ number_format($product->price, 2) }}</p>
                        <span class="px-2 py-1 inline-block text-xs rounded-full
                            {{ $product->stock > 10 ? 'bg-green-800/30 text-green-400' : ($product->stock > 0 ? 'bg-amber-800/30 text-amber-400' : 'bg-rose-800/30 text-rose-400') }}">
                            {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
                        </span>
                        <div class="mt-2 flex justify-between items-center">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-yellow-400 hover:text-yellow-500 flex items-center text-sm">
                                Edit
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="text-rose-400 hover:text-rose-500 text-sm flex items-center">
                                    Delete
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <style>
        body { font-family: 'Inter', sans-serif; }
        a, button { transition: all 0.2s ease; }
    </style>
</x-app-layout>