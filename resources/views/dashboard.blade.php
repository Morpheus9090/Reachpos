<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-black via-gray-900 to-gray-800 py-16 px-4">
        <div class="max-w-7xl mx-auto space-y-12">

            <!-- Header -->
            <br>
            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
                <div class="flex items-center space-x-4">
                    <svg class="w-12 h-12 text-yellow-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L15 8l6 1-4 4 1 6-5-3-5 3 1-6-4-4 6-1 3-6z"/>
                    </svg>
                    <div>
                        <h1 class="text-3xl font-extrabold text-yellow-400">Hey, {{ Auth::user()->username }}</h1>
                        <p class="text-gray-300 mt-1">Your latest stats at a glance</p>
                    </div>
                </div>
                <div class="mt-4 md:mt-0 flex space-x-2">
                    <a href="{{ route('products.index') }}">
                    <button class="luxury-button px-6 py-3 text-sm bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600">
                        <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        New Order
                    </button>
                    </a>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-black/70 backdrop-blur-md shadow-lg rounded-2xl p-6 flex items-center space-x-4 border border-yellow-400 hover:scale-105 transition-transform">
                    <svg class="w-10 h-10 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3z"/>
                    </svg>
                    <div>
                        <p class="text-sm text-yellow-300 uppercase font-medium">Total Orders</p>
                        <p class="text-2xl font-bold text-yellow-400">{{ $totalOrders }}</p>
                    </div>
                </div>

                <div class="bg-black/70 backdrop-blur-md shadow-lg rounded-2xl p-6 flex items-center space-x-4 border border-yellow-400 hover:scale-105 transition-transform">
                    <svg class="w-10 h-10 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m4-4H8"/>
                    </svg>
                    <div>
                        <p class="text-sm text-yellow-300 uppercase font-medium">Total Sales</p>
                        <p class="text-2xl font-bold text-yellow-400">${{ number_format($totalSales, 2) }}</p>
                    </div>
                </div>

                <div class="bg-black/70 backdrop-blur-md shadow-lg rounded-2xl p-6 flex items-center space-x-4 border border-yellow-400 hover:scale-105 transition-transform">
                    <svg class="w-10 h-10 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <div>
                        <p class="text-sm text-yellow-300 uppercase font-medium">Pending Orders</p>
                        <p class="text-2xl font-bold text-yellow-400">{{ $pendingOrders }}</p>
                    </div>
                </div>
            </div>

            <!-- Recent Orders Table -->
            <div class="bg-black/80 backdrop-blur-md shadow-2xl rounded-3xl overflow-hidden border border-yellow-400">
                <div class="p-6 bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600">
                    <h2 class="text-2xl font-semibold text-black flex items-center space-x-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                        </svg>
                        <span>Recent Orders</span>
                    </h2>
                </div>

                <div class="divide-y divide-gray-700">
                    @forelse($orders as $order)
                        <div class="p-6 flex flex-col md:flex-row justify-between items-start md:items-center {{ $loop->even ? 'bg-black/50' : 'bg-black/30' }} hover:bg-black/60 transition-colors rounded-b-2xl border-b border-yellow-400">
                            <div class="flex items-center space-x-4">
                                <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <div>
                                    <p class="text-gray-300 text-sm">Order #{{ $order->id }} - {{ $order->created_at->format('M d, Y') }}</p>
                                    <p class="text-yellow-400 font-bold text-lg">${{ number_format($order->total_amount, 2) }}</p>
                                    <p class="text-sm font-medium {{ $order->status === 'completed' ? 'text-green-500' : 'text-yellow-400' }}">
                                        {{ ucfirst($order->status) }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-4 md:mt-0">
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="inline-block bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 text-black font-semibold py-2 px-5 rounded-xl hover:opacity-90 transition-all">
                                    View
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-gray-400">
                            No recent orders available.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>