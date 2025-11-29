<div>
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Produk</p>
                    <p class="text-3xl font-bold text-emerald-600">{{ $stats['totalProducts'] }}</p>
                </div>
                <div class="bg-emerald-100 rounded-full p-3">
                    <i class="fas fa-box text-emerald-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Pesanan</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['totalOrders'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-shopping-cart text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Pengguna</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['totalUsers'] }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-users text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-green-600">Rp {{ number_format($stats['totalRevenue'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-money-bill-wave text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-xl font-bold">Pesanan Terbaru</h3>
            </div>
            <div class="p-6">
                @forelse($recentOrders as $order)
                <div class="flex items-center justify-between mb-4 pb-4 border-b last:border-b-0">
                    <div>
                        <p class="font-semibold">{{ $order->user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $order->order_date->format('d M Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        <span class="text-xs px-2 py-1 rounded 
                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                            @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                            @elseif($order->status == 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Belum ada pesanan</p>
                @endforelse
            </div>
        </div>

        <!-- Low Stock Products -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-xl font-bold">Stok Menipis</h3>
            </div>
            <div class="p-6">
                @forelse($lowStock as $product)
                <div class="flex items-center justify-between mb-4 pb-4 border-b last:border-b-0">
                    <div class="flex-1">
                        <p class="font-semibold">{{ $product->name }}</p>
                        <p class="text-sm text-gray-600">{{ $product->category->name }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-lg font-bold {{ $product->stock < 5 ? 'text-red-600' : 'text-orange-600' }}">
                            {{ $product->stock }} unit
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Semua produk stok aman</p>
                @endforelse
            </div>
        </div>
    </div>

    @if($stats['pendingOrders'] > 0)
    <div class="mt-6 bg-yellow-100 border border-yellow-400 text-yellow-800 px-6 py-4 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-exclamation-triangle text-2xl mr-4"></i>
            <div>
                <p class="font-bold">Ada {{ $stats['pendingOrders'] }} pesanan yang menunggu!</p>
                <p class="text-sm">Segera proses pesanan untuk kepuasan pelanggan.</p>
            </div>
        </div>
    </div>
    @endif
</div>
