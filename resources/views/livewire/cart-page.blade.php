<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Keranjang Belanja</h1>

    @if (session()->has('message'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('message') }}
    </div>
    @endif

    @if($cartItems->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                @foreach($cartItems as $item)
                <div class="flex items-center gap-4 p-4 border-b last:border-b-0">
                    <div class="w-24 h-24 bg-gray-200 rounded flex-shrink-0">
                        @if($item->product->image_url)
                        <img src="{{ asset('storage/' . $item->product->image_url) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-image text-3xl text-gray-400"></i>
                        </div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <h3 class="font-bold text-lg">{{ $item->product->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $item->product->category->name }}</p>
                        <p class="text-emerald-600 font-semibold mt-1">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex items-center border rounded">
                            <button wire:click="updateQuantity({{ $item->cart_id }}, {{ $item->quantity - 1 }})" class="px-3 py-1 hover:bg-gray-100">-</button>
                            <span class="px-4 py-1 border-x">{{ $item->quantity }}</span>
                            <button wire:click="updateQuantity({{ $item->cart_id }}, {{ $item->quantity + 1 }})" class="px-3 py-1 hover:bg-gray-100">+</button>
                        </div>

                        <div class="text-right w-32">
                            <p class="font-bold text-lg">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>

                        <button wire:click="removeItem({{ $item->cart_id }})" class="text-red-500 hover:text-red-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                <button wire:click="clearCart" class="text-red-600 hover:text-red-700 font-semibold">
                    <i class="fas fa-trash mr-2"></i>Kosongkan Keranjang
                </button>
            </div>
        </div>

        <!-- Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-20">
                <h2 class="text-2xl font-bold mb-6">Ringkasan Belanja</h2>
                
                <div class="space-y-3 mb-6 pb-6 border-b">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal ({{ $cartItems->count() }} item)</span>
                        <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Ongkir</span>
                        <span class="font-semibold">Dihitung saat checkout</span>
                    </div>
                </div>

                <div class="flex justify-between mb-6 text-xl">
                    <span class="font-bold">Total</span>
                    <span class="font-bold text-emerald-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <a href="/checkout" wire:navigate class="block w-full bg-emerald-600 text-white text-center px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 mb-3">
                    Checkout
                </a>

                <a href="/catalog" wire:navigate class="block w-full bg-gray-200 text-gray-700 text-center px-6 py-3 rounded-lg font-semibold hover:bg-gray-300">
                    Lanjut Belanja
                </a>

                <div class="mt-6 text-sm text-gray-600 bg-blue-50 p-4 rounded">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                    <span>Untuk menyelesaikan pemesanan, Anda akan dihubungkan ke WhatsApp admin.</span>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <i class="fas fa-shopping-cart text-6xl text-gray-400 mb-4"></i>
        <h2 class="text-2xl font-bold mb-2">Keranjang Belanja Kosong</h2>
        <p class="text-gray-600 mb-6">Belum ada produk di keranjang Anda</p>
        <a href="/catalog" wire:navigate class="inline-block bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700">
            Mulai Belanja
        </a>
    </div>
    @endif
</div>