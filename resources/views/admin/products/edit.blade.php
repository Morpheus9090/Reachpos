<x-app-layout>
    <div class="min-h-screen bg-black py-8 px-4">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <br>
            <div class="mb-10">
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-sm text-yellow-400 hover:text-yellow-300 mb-4 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Products
                </a>
                <h1 class="text-3xl font-light text-yellow-400 tracking-wide">Edit Product</h1>
                <p class="text-yellow-300 text-sm mt-2">Update product details with precision</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-6 bg-rose-900 border-l-4 border-rose-500 text-rose-300 p-4 rounded-lg shadow-md">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 mr-3 mt-0.5 text-rose-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <p class="font-medium">Please correct the following errors:</p>
                            <ul class="list-disc list-inside text-sm mt-1 ml-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Edit Form -->
            <div class="bg-gray-900 rounded-xl shadow-lg border border-yellow-500 overflow-hidden">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Product Name</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                                class="w-full border border-yellow-400 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200 bg-gray-800 text-yellow-100">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Category</label>
                            <select name="category_id" class="w-full border border-yellow-400 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200 appearance-none bg-gray-800 text-yellow-100">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Price ($)</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required
                                class="w-full border border-yellow-400 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200 bg-gray-800 text-yellow-100">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Cost ($)</label>
                            <input type="number" step="0.01" name="cost" value="{{ old('cost', $product->cost) }}" required
                                class="w-full border border-yellow-400 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200 bg-gray-800 text-yellow-100">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Stock Quantity</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                                class="w-full border border-yellow-400 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200 bg-gray-800 text-yellow-100">
                        </div>
                    </div>

                    <!-- Image Section -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-yellow-400 mb-4 border-b border-yellow-500 pb-2">Product Images</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Current Images -->
                            <div class="space-y-4">
                                @if ($product->image_1)
                                    <div>
                                        <p class="text-sm text-yellow-300 mb-2">Current Front Image</p>
                                        <div class="border border-yellow-500 rounded-lg p-2 bg-gray-800">
                                            <img src="{{ asset('storage/products/' . $product->image_1) }}" class="w-full h-48 object-contain mx-auto rounded-md">
                                        </div>
                                    </div>
                                @endif
                                @if ($product->image_2)
                                    <div>
                                        <p class="text-sm text-yellow-300 mb-2">Current Back Image</p>
                                        <div class="border border-yellow-500 rounded-lg p-2 bg-gray-800">
                                            <img src="{{ asset('storage/products/' . $product->image_2) }}" class="w-full h-48 object-contain mx-auto rounded-md">
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Replacement Images -->
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-yellow-400 mb-2">Replace Front Image</label>
                                    <div class="flex items-center justify-center w-full">
                                        <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-yellow-400 rounded-lg cursor-pointer bg-gray-800 hover:bg-gray-700 transition-colors duration-200">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <svg class="w-8 h-8 mb-3 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <p class="mb-2 text-sm text-yellow-300">Click to upload front image</p>
                                            </div>
                                            <input type="file" name="image_1" accept=".jpg,.jpeg,.png" class="hidden">
                                        </label>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-yellow-400 mb-2">Replace Back Image</label>
                                    <div class="flex items-center justify-center w-full">
                                        <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-yellow-400 rounded-lg cursor-pointer bg-gray-800 hover:bg-gray-700 transition-colors duration-200">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <svg class="w-8 h-8 mb-3 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <p class="mb-2 text-sm text-yellow-300">Click to upload back image</p>
                                            </div>
                                            <input type="file" name="image_2" accept=".jpg,.jpeg,.png" class="hidden">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end pt-4 border-t border-yellow-500">
                        <button type="submit" class="bg-gradient-to-r from-yellow-600 to-yellow-400 text-black px-8 py-3 text-sm font-medium rounded-lg shadow-md hover:from-yellow-500 hover:to-yellow-300 transition-all duration-200 flex items-center transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Update file input label with selected file name
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(e) {
                const fileName = e.target.files[0]?.name;
                if (fileName) {
                    const label = this.closest('label').querySelector('p');
                    label.textContent = fileName;
                    label.classList.add('text-yellow-400', 'font-medium');
                }
            });
        });
    </script>
</x-app-layout>