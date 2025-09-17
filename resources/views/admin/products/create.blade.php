<x-app-layout>
    <div class="min-h-screen bg-gray-900 py-8 px-4">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <br>
            <div class="mb-10">
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-sm text-yellow-400 hover:text-yellow-500 mb-4 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Products
                </a>
                <h1 class="text-3xl font-light bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 bg-clip-text text-transparent tracking-wide">
                    Create New Product
                </h1>
                <p class="text-yellow-300 text-sm mt-2">Add a new product to your luxury collection</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-6 bg-red-900 border-l-4 border-red-700 text-red-300 p-4 rounded-lg shadow-lg">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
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

            <!-- Form Card -->
            <div class="bg-gray-800 rounded-xl shadow-xl border border-gray-700 overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-500 to-yellow-400 h-2 w-full"></div>
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8 text-gray-100">
                    @csrf

                    <!-- Inputs -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Product Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="w-full border border-yellow-500 rounded-lg px-4 py-3 bg-gray-900 text-gray-100 placeholder-yellow-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Category</label>
                            <select name="category_id" required
                                class="w-full border border-yellow-500 rounded-lg px-4 py-3 bg-gray-900 text-gray-100 placeholder-yellow-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200 appearance-none">
                                <option value="" disabled selected>Select a category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Price ($)</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price') }}" required
                                class="w-full border border-yellow-500 rounded-lg px-4 py-3 bg-gray-900 text-gray-100 placeholder-yellow-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200" placeholder="0.00">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Cost ($)</label>
                            <input type="number" step="0.01" name="cost" value="{{ old('cost') }}" required
                                class="w-full border border-yellow-500 rounded-lg px-4 py-3 bg-gray-900 text-gray-100 placeholder-yellow-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200" placeholder="0.00">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-yellow-400 mb-2">Stock Quantity</label>
                            <input type="number" name="stock" value="{{ old('stock') }}" required
                                class="w-full border border-yellow-500 rounded-lg px-4 py-3 bg-gray-900 text-gray-100 placeholder-yellow-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors duration-200" placeholder="0">
                        </div>
                    </div>

                    <!-- Images -->
                    <div>
                        <h3 class="text-lg font-medium bg-gradient-to-r from-yellow-400 to-yellow-500 bg-clip-text text-transparent mb-4 border-b border-gray-700 pb-2">Product Images</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-yellow-400 mb-2">Front Image</label>
                                <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-yellow-500 rounded-xl cursor-pointer bg-gray-900 hover:border-yellow-400 transition-all duration-200">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-sm text-yellow-300">Upload front image</p>
                                        <p class="text-xs text-yellow-400">JPG, PNG (Max: 2MB)</p>
                                    </div>
                                    <input type="file" name="image_1" accept=".jpg,.jpeg,.png" class="hidden">
                                </label>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-yellow-400 mb-2">Back Image</label>
                                <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-yellow-500 rounded-xl cursor-pointer bg-gray-900 hover:border-yellow-400 transition-all duration-200">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-sm text-yellow-300">Upload back image</p>
                                        <p class="text-xs text-yellow-400">JPG, PNG (Max: 2MB)</p>
                                    </div>
                                    <input type="file" name="image_2" accept=".jpg,.jpeg,.png" class="hidden">
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end pt-4 border-t border-gray-700">
                        <button type="submit" class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-gray-900 px-8 py-3 text-sm font-medium rounded-lg shadow-lg hover:from-yellow-500 hover:to-yellow-600 transition-all duration-300 flex items-center transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Create Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Update file input label with selected file name (luxury theme)
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(e) {
                const fileName = e.target.files[0]?.name;
                if (fileName) {
                    const label = this.previousElementSibling;
                    const textEl = label.querySelector('p:first-of-type');
                    textEl.textContent = fileName;
                    textEl.classList.add('font-bold', 'bg-clip-text', 'text-transparent', 'bg-gradient-to-r', 'from-yellow-400', 'to-yellow-500');
                    const icon = label.querySelector('svg');
                    if (icon) icon.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout>