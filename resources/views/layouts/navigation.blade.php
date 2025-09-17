<nav class="nav-bar">
    <div class="nav-container">
        <!-- Logo -->
        <a href="{{ route('products.index') }}" class="nav-logo">Reach Phones</a>

        <!-- Right side -->
        <div class="nav-actions">
            @auth
                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="nav-icon-btn relative">
    <svg xmlns="http://www.w3.org/2000/svg" class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6m1.5-6l-1.5 6h9M17 21a2 2 0 100-4 2 2 0 000 4zM9 21a2 2 0 100-4 2 2 0 000 4z"/>
    </svg>
    <span class="cart-badge">{{ array_sum(array_column(session('cart', []), 'quantity')) }}</span>
</a>

                <!-- Admin menu -->
                @if (Auth::user()->role === 'admin')
                    <div class="dropdown" id="adminDropdown">
                        <button class="dropdown-btn" onclick="toggleAdminDropdown()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </button>
                        <div class="dropdown-menu hidden" id="adminDropdownMenu">
                            <a href="{{ route('admin.products.index') }}">📦 Manage Products</a>
                        </div>
                    </div>
                @endif

                <!-- User menu -->
                <div class="dropdown" id="userDropdown">
                    <button class="dropdown-btn" onclick="toggleDropdown()">
                        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 000-7z"/>
                        </svg>
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="nav-icon-small" id="dropdownArrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu hidden" id="dropdownMenu">
                        <a href="{{ route('dashboard') }}">🏠 Home</a>
                        <a href="{{ route('products.index') }}">🛍️ Shop</a>
                        <a href="{{ route('orders.index') }}">📑 My Orders</a>
                        <a href="{{ route('profile.edit') }}">⚙️ Account</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">🚪 Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="nav-link">Login</a>
                <a href="{{ route('register') }}" class="nav-btn">Register</a>
            @endauth
        </div>
    </div>
</nav>

<style>
/* Black + gold nav theme */
.nav-bar {
    background: #000;
    border-bottom: 1px solid rgba(255, 215, 0, 0.3);
    box-shadow: 0 4px 20px rgba(255, 215, 0, 0.15);
    position: relative;
    z-index: 50;
}
.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 4.5rem;
}
.nav-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 700;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    transition: opacity 0.3s ease;
}
.nav-logo:hover { opacity: 0.8; }

/* Right side */
.nav-actions { display: flex; align-items: center; gap: 1.5rem; }

/* Cart badge */
.cart-badge {
    position: absolute;
    top: -0.4rem;
    right: -0.4rem;
    background: #dc3545;
    color: #fff;
    font-size: 0.7rem;
    font-weight: 600;
    border-radius: 50%;
    width: 1.2rem;
    height: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Icons */
.nav-icon, .nav-icon-small {
    width: 1.5rem; height: 1.5rem;
    stroke: var(--gold-solid, #FFD700);
}
.nav-icon-small { width: 1rem; height: 1rem; }

/* Dropdown */
.dropdown { position: relative; }
.dropdown-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gold-solid, #FFD700);
    font-weight: 500;
    transition: opacity 0.3s ease;
}
.dropdown-btn:hover { opacity: 0.8; }

.dropdown-menu {
    position: absolute;
    right: 0;
    margin-top: 0.75rem;
    background: #111;
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 0.5rem;
    min-width: 180px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    display: flex;
    flex-direction: column;
    padding: 0.5rem 0;
    z-index: 100;
    opacity: 0;
    transform: translateY(-5px);
    transition: opacity 0.2s ease, transform 0.2s ease;
}
.dropdown-menu.show {
    display: flex !important;
    opacity: 1;
    transform: translateY(0);
}

.dropdown-menu a,
.dropdown-menu button {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1rem;
    color: var(--gold-solid, #FFD700);
    font-size: 0.95rem;
    transition: background 0.3s ease;
    text-align: left;
}
.dropdown-menu a:hover,
.dropdown-menu button:hover {
    background: rgba(255, 215, 0, 0.1);
}

/* Auth links */
.nav-link {
    color: var(--gold-solid, #FFD700);
    font-weight: 500;
    transition: opacity 0.3s ease;
}
.nav-link:hover { opacity: 0.7; }

.nav-btn {
    background: var(--gold-solid, #FFD700);
    color: #000;
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}
.nav-btn:hover { background: #FFA500; }

.hidden { display: none !important; }

/* Cart modal scrollbar */
#cartModalContent { max-height: 90vh; }
.max-h-96::-webkit-scrollbar { width: 4px; }
.max-h-96::-webkit-scrollbar-track { background: #f1f1f1; }
.max-h-96::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 2px; }
.max-h-96::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }

@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap');
</style>

<script>
function toggleDropdown() {
    const menu = document.getElementById('dropdownMenu');
    const arrow = document.getElementById('dropdownArrow');
    if (menu && arrow) {
        menu.classList.toggle('show');
        arrow.classList.toggle('rotate-180');
    }
}

function toggleAdminDropdown() {
    const menu = document.getElementById('adminDropdownMenu');
    if (menu) menu.classList.toggle('show');
}

function openCartModal() {
    const modal = document.getElementById('cartModal');
    const content = document.getElementById('cartModalContent');
    if (modal && content) {
        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
        refreshCartContents();
    }
}

function closeCartModal() {
    const modal = document.getElementById('cartModal');
    const content = document.getElementById('cartModalContent');
    if (modal && content) {
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }
}

function refreshCartContents() {
    const cartCountElement = document.getElementById('cartCount');
    if (cartCountElement) {
        fetch('/cart/count')
            .then(res => res.json())
            .then(data => { cartCountElement.textContent = data.count || 0; })
            .catch(err => console.error(err));
    }
    updateCartModalContent();
}

function handleQuantityChange(productId, action) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!token) return console.error('CSRF token not found');
    const formData = new FormData();
    formData.append('_token', token);
    formData.append('quantity', action === 'increase' ? 1 : -1);

    fetch(`/cart/update/${productId}`, { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => { if(data.success){ updateCartModalContent(); refreshCartContents(); }})
        .catch(err => console.error(err));
}

function updateCartModalContent() {
    fetch('/cart/modal-content')
        .then(res => res.json())
        .then(data => {
            if(data.success){
                const container = document.getElementById('cartItemsContainer');
                const total = document.getElementById('cartTotal');
                const itemCount = document.getElementById('cartItemCount');
                const checkoutSection = document.getElementById('checkoutSection');
                if(container) container.innerHTML = data.html;
                if(total) total.textContent = data.total;
                if(itemCount) itemCount.textContent = `${data.itemCount} item${data.itemCount !== 1 ? 's' : ''}`;
                if(checkoutSection) checkoutSection.classList.toggle('hidden', data.itemCount===0);
            }
        })
        .catch(err => console.error(err));
}

function updateCartCount() {
    fetch('/cart/count')
        .then(res => res.json())
        .then(data => { const cartCountElement = document.getElementById('cartCount'); if(cartCountElement) cartCountElement.textContent = data.count || 0; })
        .catch(err => console.error(err));
}

document.addEventListener('DOMContentLoaded', function() {
    const cartButton = document.getElementById('cartButton');
    if(cartButton) cartButton.addEventListener('click', openCartModal);

    const closeButton = document.getElementById('closeCartModal');
    if(closeButton) closeButton.addEventListener('click', closeCartModal);

    const removeAllBtn = document.getElementById('removeAllBtn');
    if(removeAllBtn){
        removeAllBtn.addEventListener('click', function() {
            if(confirm('Are you sure you want to remove all items from your cart?')){
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if(token){
                    fetch('/cart/clear',{ method:'POST', headers:{'X-CSRF-TOKEN': token} })
                        .then(res=>res.json()).then(data=>{ if(data.success){ updateCartModalContent(); updateCartCount(); } })
                        .catch(err=>console.error(err));
                }
            }
        });
    }

    document.addEventListener('click', function(e){
        if(e.target.closest('.quantity-btn')){
            const btn = e.target.closest('.quantity-btn');
            handleQuantityChange(btn.dataset.productId, btn.dataset.action);
        }
    });

    const modal = document.getElementById('cartModal');
    if(modal){ modal.addEventListener('click', e=>{ if(e.target===modal) closeCartModal(); }); }

    document.addEventListener('click', function(event){
        const userDropdown = document.getElementById('userDropdown');
        const userMenu = document.getElementById('dropdownMenu');
        const userArrow = document.getElementById('dropdownArrow');
        const adminDropdown = document.getElementById('adminDropdown');
        const adminMenu = document.getElementById('adminDropdownMenu');

        if(userDropdown && !userDropdown.contains(event.target)){ if(userMenu) userMenu.classList.remove('show'); if(userArrow) userArrow.classList.remove('rotate-180'); }
        if(adminDropdown && !adminDropdown.contains(event.target)){ if(adminMenu) adminMenu.classList.remove('show'); }
    });

    document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeCartModal(); });
});
</script>