<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-black via-gray-900 to-gray-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Back link -->
            <div class="mb-8">
                <a href="{{ route('products.index') }}"
                    class="text-amber-400 hover:text-amber-300 text-sm font-light tracking-wide flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    BACK TO COLLECTION
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <!-- Images -->
                <div class="space-y-6">
                    <div class="relative">
                        <div class="relative backdrop-blur-xl rounded-2xl p-1 aspect-square max-w-lg mx-auto">
                            @if ($product->image_1 || $product->image_2)
                                <img id="main-image"
                                    src="{{ asset('storage/products/' . ($product->image_1 ?: $product->image_2)) }}"
                                    alt="{{ $product->name }}" class="w-full h-full object-cover rounded-xl">
                            @else
                                <div class="w-full h-full rounded-xl flex items-center justify-center">
                                    <span class="text-gray-400 font-light text-lg">No Image Available</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    @if ($product->image_1 || $product->image_2)
                        <div class="flex justify-center space-x-4">
                            @if ($product->image_1)
                                <div class="thumbnail-container border-2 border-amber-500 rounded-xl overflow-hidden group"
                                    data-image="{{ asset('storage/products/' . $product->image_1) }}"
                                    data-alt="{{ $product->name }} - Front">
                                    <img src="{{ asset('storage/products/' . $product->image_1) }}"
                                        alt="{{ $product->name }} - Front" class="w-20 h-20 object-cover">
                                </div>
                            @endif
                            @if ($product->image_2)
                                <div class="thumbnail-container border-2 border-amber-500 rounded-xl overflow-hidden group"
                                    data-image="{{ asset('storage/products/' . $product->image_2) }}"
                                    data-alt="{{ $product->name }} - Back">
                                    <img src="{{ asset('storage/products/' . $product->image_2) }}"
                                        alt="{{ $product->name }} - Back" class="w-20 h-20 object-cover">
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="space-y-6 lg:pl-8">
                    <h1 class="text-4xl font-light tracking-tight leading-none">
                        <span class="bg-gradient-to-r from-amber-400 via-yellow-400 to-amber-500 bg-clip-text text-transparent">
                            {{ $product->name }}
                        </span>
                    </h1>

                    <div class="space-y-2">
                        <p class="text-3xl font-light text-amber-400 drop-shadow-md">
                            ${{ number_format($product->price, 2) }}
                        </p>
                        <p class="text-gray-400 line-through text-sm">
                            ${{ number_format($product->price * 1.3, 2) }}
                        </p>
                    </div>

                    <div class="flex items-center space-x-2 text-sm">
                        @if ($product->stock > 0)
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                                <p class="text-green-400 font-light">
                                    In Stock • {{ $product->stock }} available
                                </p>
                            </div>
                        @else
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                                <p class="text-red-400 font-light">Out of Stock</p>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('cart.add', $product) }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="bg-black/50 backdrop-blur-sm rounded-xl p-4 border border-amber-500/20 space-y-4">
                            <div class="flex items-center justify-between">
                                <label for="quantity" class="text-amber-400 font-light text-sm">Quantity:</label>
                                <select name="quantity" id="quantity"
                                    class="bg-black/50 border border-amber-500/30 text-amber-400 px-3 py-2 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400/20 appearance-none min-w-[80px]">
                                    @for ($i = 1; $i <= min(10, $product->stock); $i++)
                                        <option value="{{ $i }}" class="bg-black text-amber-400">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-amber-400">Total:</span>
                                <span class="text-lg font-light text-amber-400">$<span id="total-price">{{ number_format($product->price, 2) }}</span></span>
                            </div>
                        </div>
                        <input type="hidden" name="total_price" id="total-price-input" value="{{ $product->price }}">
                        <button type="submit" @if ($product->stock <= 0) disabled @endif
                            class="w-full bg-black text-amber-400 py-3 text-sm font-light rounded-xl border border-amber-500/20 hover:bg-gray-900 disabled:bg-gray-700 disabled:cursor-not-allowed">
                            @if ($product->stock > 0)
                                ADD TO CART
                            @else
                                SOLD OUT
                            @endif
                        </button>
                    </form>

                    <div class="grid grid-cols-3 gap-4 text-sm text-amber-400">
                        <div class="flex flex-col items-center">
                            <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                            </svg>
                            Free Shipping
                        </div>
                        <div class="flex flex-col items-center">
                            <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z"></path>
                            </svg>
                            {{ $product->category->name }}
                        </div>
                        <div class="flex flex-col items-center">
                            <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"></path>
                            </svg>
                            Delivery
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantitySelect = document.getElementById('quantity');
            const totalPriceSpan = document.getElementById('total-price');
            const totalPriceInput = document.getElementById('total-price-input');
            const price = {{ $product->price }};
            if (quantitySelect) {
                quantitySelect.addEventListener('change', function() {
                    const quantity = parseInt(this.value);
                    const total = (price * quantity).toFixed(2);
                    totalPriceSpan.textContent = total;
                    totalPriceInput.value = total;
                });
            }

            // Thumbnail image switch
            const mainImage = document.getElementById('main-image');
            const thumbnails = document.querySelectorAll('.thumbnail-container');
            thumbnails.forEach(thumbnail => {
                thumbnail.addEventListener('click', function() {
                    thumbnails.forEach(t => t.classList.remove('active-thumbnail'));
                    this.classList.add('active-thumbnail');
                    const newImageSrc = this.getAttribute('data-image');
                    const newImageAlt = this.getAttribute('data-alt');
                    if (mainImage) {
                        mainImage.style.opacity = '0';
                        setTimeout(() => {
                            mainImage.src = newImageSrc;
                            mainImage.alt = newImageAlt;
                            mainImage.style.opacity = '1';
                        }, 150);
                    }
                });
            });
        });
    </script>

    <style>
        .thumbnail-container.active-thumbnail {
            border-color: #fbbf24 !important;
            box-shadow: 0 0 5px rgba(251, 191, 36, 0.2);
        }

        select option {
            background-color: #000000;
            color: #fbbf24;
        }

        #main-image {
            transition: opacity 0.3s ease;
        }
    </style>
</x-app-layout>