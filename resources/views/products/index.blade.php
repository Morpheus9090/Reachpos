<x-app-layout>
    <div class="min-h-screen bg-black py-8 px-4">
        <div class="main-content max-w-7xl mx-auto">

            <!-- Search at Top (Full Width + Centered) -->
            <div class="search-container mb-6">
                <form id="filterForm" method="GET" action="{{ route('products.index') }}" class="search-form">
                    <input type="text" 
                           name="search" 
                           class="search-box wide-search" 
                           placeholder="Search products..." 
                           value="{{ request('search') }}" 
                           id="searchInput">
                </form>
            </div>

            <!-- Product Grid -->
            <section class="product-grid" id="productGrid">
                @include('products._product_grid', ['products' => $products])
            </section>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const filterForm = document.getElementById('filterForm');
        const productGrid = document.getElementById('productGrid');
        let searchTimeout;

        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                submitFormViaAjax();
            }, 800);
        });

        function submitFormViaAjax() {
            const formData = new FormData(filterForm);

            // Show loading indicator
            productGrid.innerHTML = '<div style="text-align: center; padding: 2rem; color: gold;">Loading...</div>';

            fetch(filterForm.action + '?' + new URLSearchParams(formData), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;
                const newProductGrid = tempDiv.querySelector('#productGrid') || tempDiv;
                productGrid.innerHTML = newProductGrid.innerHTML;
            })
            .catch(error => {
                console.error('Error:', error);
                filterForm.submit();
            });
        }

        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitFormViaAjax();
            }
        });
    </script>
</x-app-layout>