<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Dashboard</h1>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Pesanan</p>
                    <p class="text-3xl font-bold text-emerald-600">{{ $stats['totalOrders'] }}</p>
                </div>
                <i class="fas fa-shopping-bag text-4xl text-emerald-200"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Sedang Diproses</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['pendingOrders'] }}</p>
                </div>
                <i class="fas fa-clock text-4xl text-blue-200"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Selesai</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['completedOrders'] }}</p>
                </div>
                <i class="fas fa-check-circle text-4xl text-green-200"></i>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="/dashboard/profile" wire:navigate class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
            <i class="fas fa-user text-4xl text-emerald-600 mb-4"></i>
            <h3 class="font-bold text-lg">Profil Saya</h3>
            <p class="text-gray-600 text-sm">Edit informasi profil</p>
        </a>

        <a href="/dashboard/orders" wire:navigate class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
            <i class="fas fa-box text-4xl text-blue-600 mb-4"></i>
            <h3 class="font-bold text-lg">Pesanan Saya</h3>
            <p class="text-gray-600 text-sm">Lihat riwayat pesanan</p>
        </a>

        <a href="/catalog" wire:navigate class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
            <i class="fas fa-shopping-cart text-4xl text-purple-600 mb-4"></i>
            <h3 class="font-bold text-lg">Belanja</h3>
            <p class="text-gray-600 text-sm">Mulai berbelanja</p>
        </a>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-2xl font-bold">Pesanan Terbaru</h2>
        </div>
        <div class="p-6">
            @forelse($recentOrders as $order)
            <div class="flex items-center justify-between mb-4 pb-4 border-b last:border-b-0">
                <div>
                    <p class="font-semibold">Pesanan #{{ $order->order_id }}</p>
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
            <p class="text-gray-500 text-center py-8">Belum ada pesanan</p>
            @endforelse
        </div>
    </div>
</div>