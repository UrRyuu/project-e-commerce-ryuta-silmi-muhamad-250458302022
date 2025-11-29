<div>
    @if (session()->has('message'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('message') }}
    </div>
    @endif

    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <div class="grid grid-cols-2 gap-4">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari berdasarkan nama/email..." class="px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500">
                
                <select wire:model.live="statusFilter" class="px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                    <tr>
                        <td class="px-6 py-4">#{{ $order->order_id }}</td>
                        <td class="px-6 py-4">
                            <div class="font-semibold">{{ $order->user->name }}</div>
                            <div class="text-sm text-gray-600">{{ $order->user->email }}</div>
                        </td>
                        <td class="px-6 py-4">{{ $order->order_date->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4 font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <select wire:change="updateStatus({{ $order->order_id }}, $event.target.value)" 
                                    class="px-3 py-1 rounded text-sm border-none focus:ring-2 
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                    @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                                    @elseif($order->status == 'completed') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </td>
                        <td class="px-6 py-4">
                            <button onclick="toggleDetails{{ $order->order_id }}()" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                        </td>
                    </tr>
                    <tr id="details{{ $order->order_id }}" style="display: none;">
                        <td colspan="6" class="px-6 py-4 bg-gray-50">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-bold mb-2">Alamat Pengiriman:</h4>
                                    <p class="text-gray-700">{{ $order->shipping_address }}</p>
                                </div>
                                <div>
                                    <h4 class="font-bold mb-2">Item Pesanan:</h4>
                                    <div class="space-y-2">
                                        @foreach($order->orderItems as $item)
                                        <div class="flex justify-between text-sm">
                                            <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                                            <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <script>
                        function toggleDetails{{ $order->order_id }}() {
                            const row = document.getElementById('details{{ $order->order_id }}');
                            row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
                        }
                    </script>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada pesanan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>