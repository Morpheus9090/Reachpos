<x-app-layout>
    <div class="min-h-screen">
        <div class="luxury-container">
            <h1 class="luxury-title">My Orders</h1>

            @if(session('success'))
                <div class="luxury-alert luxury-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($orders->count() > 0)
                <div class="luxury-orders-list">
                    @foreach($orders as $order)
                        <div class="luxury-order-card">
                            <div class="luxury-order-info">
                                <p class="luxury-order-id">Order #{{ $order->id }} - {{ $order->created_at->format('M d, Y') }}</p>
                                <p class="luxury-order-amount">${{ number_format($order->total_amount, 2) }}</p>
                                @php
                                    $statusClass = 'luxury-status-other';
                                    if ($order->status === 'completed') {
                                        $statusClass = 'luxury-status-completed';
                                    } elseif ($order->status === 'pending') {
                                        $statusClass = 'luxury-status-pending';
                                    }
                                @endphp
                                <span class="luxury-order-status {{ $statusClass }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <div>
                                <a href="{{ route('orders.show', $order->id) }}" class="luxury-view-button">
                                    View Order
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="luxury-empty-state">
                    <div class="luxury-empty-icon">📦</div>
                    <p class="luxury-empty-text">You have no orders yet.</p>
                    <a href="{{ route('products.index') }}" class="luxury-view-button">
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const orderCards = document.querySelectorAll('.luxury-order-card');
            orderCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            const emptyState = document.querySelector('.luxury-empty-state');
            if (emptyState) {
                emptyState.style.opacity = '0';
                setTimeout(() => {
                    emptyState.style.transition = 'opacity 0.8s ease';
                    emptyState.style.opacity = '1';
                }, 300);
            }
        });
    </script>
</x-app-layout>
<style>
    .min-h-screen {
        min-height: 100vh;
        background: linear-gradient(135deg, #1f1f1f 0%, #111 100%);
        padding: 1rem 0;
        color: #fef3c7;
    }
    
    .luxury-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem;
    }
    
    .luxury-title {
        font-size: 2.25rem;
        font-weight: 700;
        margin-bottom: 2rem;
        background: linear-gradient(to right, #facc15, #eab308);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
    }
    
    .luxury-alert {
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        font-weight: 500;
        display: flex;
        align-items: center;
    }
    
    .luxury-alert-success {
        background: linear-gradient(to right, #fef9c3, #fef3c7);
        color: #854d0e;
        border-left: 4px solid #facc15;
    }
    
    .luxury-order-card {
        background: rgba(30, 30, 30, 0.85);
        backdrop-filter: blur(8px);
        border-radius: 16px;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(250, 204, 21, 0.5);
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    }
    
    .luxury-order-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px -5px rgba(0,0,0,0.5);
    }
    
    .luxury-order-info {
        flex: 1;
    }
    
    .luxury-order-id {
        font-size: 0.9rem;
        color: #d4af37;
        margin-bottom: 0.5rem;
    }
    
    .luxury-order-amount {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(to right, #facc15, #fbbf24);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 0.5rem;
    }
    
    .luxury-order-status {
        display: inline-block;
        padding: 0.35rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .luxury-status-completed {
        background: linear-gradient(to right, #fbbf24, #f59e0b);
        color: black;
    }
    
    .luxury-status-pending {
        background: linear-gradient(to right, #d97706, #b45309);
        color: black;
    }
    
    .luxury-status-other {
        background: linear-gradient(to right, #6b7280, #9ca3af);
        color: black;
    }
    
    .luxury-view-button {
        background: linear-gradient(to right, #facc15, #eab308);
        color: black;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(250, 204, 21, 0.3);
        display: inline-block;
    }
    
    .luxury-view-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(250, 204, 21, 0.5);
    }
    
    .luxury-empty-state {
        text-align: center;
        padding: 3rem;
        background: rgba(30, 30, 30, 0.85);
        backdrop-filter: blur(8px);
        border-radius: 16px;
        margin-top: 2rem;
    }
    
    .luxury-empty-text {
        font-size: 1.1rem;
        color: #d4af37;
        margin-bottom: 1.5rem;
    }
    
    .luxury-empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        background: linear-gradient(to right, #facc15, #fbbf24);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    @media (max-width: 768px) {
        .luxury-container {
            padding: 1rem;
        }
        
        .luxury-title {
            font-size: 1.75rem;
        }
        
        .luxury-order-card {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
    }
</style>
