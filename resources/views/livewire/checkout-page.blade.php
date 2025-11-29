<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Checkout -->
        <div class="lg:col-span-2">
            <form wire:submit.prevent="checkout" id="checkout-form">
                <!-- Customer Info -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-4">Informasi Pelanggan</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Nama</label>
                            <input type="text" value="{{ auth()->user()->name }}" disabled class="w-full px-4 py-2 border rounded-lg bg-gray-100">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Email</label>
                            <input type="text" value="{{ auth()->user()->email }}" disabled class="w-full px-4 py-2 border rounded-lg bg-gray-100">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-gray-700 font-semibold mb-2">Nomor Telepon</label>
                            <input type="text" value="{{ auth()->user()->phone }}" disabled class="w-full px-4 py-2 border rounded-lg bg-gray-100">
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-4">Alamat Pengiriman</h2>
                    <textarea wire:model="shipping_address" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500" placeholder="Masukkan alamat lengkap pengiriman..."></textarea>
                    @error('shipping_address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Payment Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                    <h3 class="font-bold text-lg mb-2 flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        Metode Pembayaran
                    </h3>
                    <p class="text-gray-700">Anda akan melakukan pembayaran melalui Midtrans (Snap).</p>
                </div>

                <!-- Tombol bayar -->
                <button type="submit" class="w-full bg-emerald-600 text-white px-6 py-4 rounded-lg font-bold text-lg hover:bg-emerald-700 flex items-center justify-center">
                    <i class="fas fa-credit-card text-2xl mr-3"></i>
                    Check Out   
                </button>
            </form>
        </div>

        <!-- Ringkasan Pesanan -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-20">
                <h2 class="text-2xl font-bold mb-6">Ringkasan Pesanan</h2>

                <div class="space-y-4 mb-6 max-h-64 overflow-y-auto">
                    @foreach($cartItems as $item)
                    <div class="flex items-start gap-3 pb-4 border-b">
                        <div class="w-16 h-16 bg-gray-200 rounded flex-shrink-0">
                            @if($item->product->image_url)
                            <img src="{{ asset('storage/' . $item->product->image_url) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded">
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-sm">{{ $item->product->name }}</h4>
                            <p class="text-xs text-gray-600">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                            <p class="text-emerald-600 font-bold">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="space-y-3 pb-6 border-b">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Ongkir</span>
                        <span class="font-semibold">Konfirmasi via WA</span>
                    </div>
                </div>

                <div class="flex justify-between mt-6 text-xl">
                    <span class="font-bold">Total</span>
                    <span class="font-bold text-emerald-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Snap Midtrans --}}
<script 
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('services.midtrans.client_key') }}">
</script>

<script>
    // ❗ EVENT HARUS SAMA DENGAN DISPATCH DI LIVEWIRE
    window.addEventListener('snap-pay', function(event) {
        snap.pay(event.detail.token, {
            onSuccess: function(result) {
                window.location.href = "/payment-success";
            },
            onPending: function(result) {
                window.location.href = "/payment-pending";
            },
            onError: function(result) {
                window.location.href = "/payment-failed";
            }
        });
    });
</script>
