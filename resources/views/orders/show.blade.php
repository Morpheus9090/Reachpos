<style>
    .min-h-screen {
        min-height: 100vh;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        padding: 1rem 0;
    }
    
    .luxury-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem;
    }
    
    .luxury-back-link {
        display: inline-flex;
        align-items: center;
        color: #8b5cf6;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 1.5rem;
        text-decoration: none;
        transition: color 0.3s ease;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
    }
    
    .luxury-back-link:hover {
        color: #7c3aed;
        background: rgba(255, 255, 255, 0.9);
    }
    
    .luxury-title {
        font-size: 2.25rem;
        font-weight: 700;
        margin-bottom: 2rem;
        background: linear-gradient(to right, #0ea5e9, #8b5cf6, #ec4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .luxury-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .luxury-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .luxury-table thead {
        background: linear-gradient(to right, #f3e8ff, #e0e7ff);
    }
    
    .luxury-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #4f46e5;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .luxury-table td {
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f3f4f6;
        color: #4b5563;
        transition: background-color 0.2s ease;
    }
    
    .luxury-table tbody tr:hover td {
        background-color: #faf5ff;
    }
    
    .luxury-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .luxury-total-container {
        display: flex;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 2px dashed #e5e7eb;
    }
    
    .luxury-total-inner {
        text-align: right;
    }
    
    .luxury-total-label {
        font-size: 0.9rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    
    .luxury-total-amount {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(to right, #0ea5e9, #8b5cf6, #ec4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .luxury-status-container {
        display: flex;
        justify-content: flex-end;
        margin-top: 1rem;
    }
    
    .luxury-status {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
    }
    
    .luxury-status-completed {
        background: linear-gradient(to right, #10b981, #34d399);
        color: white;
    }
    
    .luxury-status-pending {
        background: linear-gradient(to right, #f59e0b, #fbbf24);
        color: white;
    }
    
    .luxury-status-other {
        background: linear-gradient(to right, #6b7280, #9ca3af);
        color: white;
    }
    
    @media (max-width: 768px) {
        .luxury-container {
            padding: 1rem;
        }
        
        .luxury-table {
            display: block;
            overflow-x: auto;
        }
        
        .luxury-table th,
        .luxury-table td {
            padding: 0.75rem 0.5rem;
        }
        
        .luxury-title {
            font-size: 1.75rem;
        }
    }
</style>

<x-app-layout>
    <div class="min-h-screen">
        <div class="luxury-container">
            <a href="{{ route('orders.index') }}" class="luxury-back-link">
                ← Back to Orders
            </a>

            <h1 class="luxury-title">Order #{{ $sale->id }}</h1>

            <div class="luxury-card">
                <table class="luxury-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td class="text-gray-900 font-medium">{{ $item->product->name ?? 'Deleted Product' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td class="font-medium">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="luxury-total-container">
                    <div class="luxury-total-inner">
                        <p class="luxury-total-label">Total:</p>
                        <p class="luxury-total-amount">${{ number_format($sale->total_amount, 2) }}</p>
                    </div>
                </div>

                <div class="luxury-status-container">
                    @php
                        $statusClass = 'luxury-status-other';
                        if ($sale->status === 'completed') {
                            $statusClass = 'luxury-status-completed';
                        } elseif ($sale->status === 'pending') {
                            $statusClass = 'luxury-status-pending';
                        }
                    @endphp
                    <span class="luxury-status {{ $statusClass }}">
                        {{ ucfirst($sale->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add animation to table rows
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('.luxury-table tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateX(20px)';
                setTimeout(() => {
                    row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateX(0)';
                }, index * 100);
            });
        });
    </script>
</x-app-layout>