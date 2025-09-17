@foreach($products as $product)
    <div class="product-card" onclick="window.location='{{ route('products.show', $product) }}'">
        <div class="product-image-container">
            @if($product->image_1)
                <img src="{{ asset('storage/products/' . $product->image_1) }}" class="product-image">
            @else
                <div class="no-image-placeholder">
                    No Image
                </div>
            @endif
        </div>

        <div class="product-content">
            <div class="brand-name">{{ $product->category->name ?? 'No Category' }}</div>
            <div class="product-name">{{ $product->name }}</div>
            <div class="product-footer">
                <div class="stock-status {{ $product->stock > 0 ? 'in-stock' : 'out-of-stock' }}">
                    {{ $product->stock > 0 ? 'In Stock: '.$product->stock : 'Out of Stock' }}
                </div>
                <div class="price">${{ number_format($product->price, 2) }}</div>
            </div>
        </div>
    </div>
@endforeach