<div class="container mx-auto px-4 py-8 text-gray-900">
    @if (session()->has('message'))
    <div class="bg-gray-100 border border-gray-300 text-gray-800 px-4 py-3 rounded mb-4">
        {{ session('message') }}
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <!-- Product Image -->
        <div>
            <div class="bg-gray-100 rounded-lg overflow-hidden aspect-square flex items-center justify-center">
                @if($product->image_url)
                <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                <i class="fas fa-image text-9xl text-gray-400"></i>
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <div class="mb-4 space-x-2">
                <span class="inline-block bg-gray-200 text-gray-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $product->category->name }}
                </span>
                @if($product->is_best_seller)
                <span class="inline-block bg-gray-800 text-white px-3 py-1 rounded-full text-sm font-semibold">
                    ★ Best Seller
                </span>
                @endif
                @if($product->is_new)
                <span class="inline-block border border-gray-800 text-gray-800 px-3 py-1 rounded-full text-sm font-semibold">
                    Baru
                </span>
                @endif
            </div>

            <h1 class="text-4xl font-bold mb-4">{{ $product->name }}</h1>
            
            <div class="mb-6">
                <span class="text-4xl font-bold text-gray-800">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>

            <div class="mb-6 pb-6 border-b border-gray-300">
                <p class="text-gray-700 leading-relaxed">{{ $product->description ?? 'Deskripsi produk belum tersedia.' }}</p>
            </div>

            <div class="mb-6">
                <div class="flex items-center mb-4">
                    <span class="text-gray-700 font-semibold mr-4">Stok:</span>
                    <span class="text-lg {{ $product->stock > 0 ? 'text-gray-800' : 'text-gray-500 italic' }}">
                        {{ $product->stock > 0 ? $product->stock . ' tersedia' : 'Habis' }}
                    </span>
                </div>

                @if($product->stock > 0)
                <div class="flex items-center mb-6">
                    <span class="text-gray-700 font-semibold mr-4">Jumlah:</span>
                    <div class="flex items-center border rounded border-gray-400">
                        <button wire:click="decrementQuantity" class="px-4 py-2 hover:bg-gray-100">-</button>
                        <span class="px-6 py-2 border-x border-gray-400">{{ $quantity }}</span>
                        <button wire:click="incrementQuantity" class="px-4 py-2 hover:bg-gray-100">+</button>
                    </div>
                </div>

                <div class="flex gap-4">
                    @auth
                    <button wire:click="addToCart" class="flex-1 bg-gray-900 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition">
                        <i class="fas fa-cart-plus mr-2"></i>Tambah ke Keranjang
                    </button>
                    <button wire:click="buyNow" class="flex-1 border border-gray-900 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                        <i class="fas fa-shopping-bag mr-2"></i>Beli Sekarang
                    </button>
                    @else
                    <a href="/login" class="flex-1 bg-gray-900 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 text-center transition">
                        Login untuk Membeli
                    </a>
                    @endauth
                </div>
                @else
                <div class="bg-gray-100 border border-gray-300 text-gray-600 px-4 py-3 rounded">
                    Produk ini sedang tidak tersedia
                </div>
                @endif
            </div>

            <!-- Contact Admin -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <p class="text-sm text-gray-600 mb-2">Butuh bantuan? Hubungi kami:</p>
                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20produk%20{{ urlencode($product->name) }}" 
                target="_blank" 
                class="inline-flex items-center border border-gray-900 text-gray-900 px-4 py-2 rounded hover:bg-gray-900 hover:text-white transition">
                    <i class="fab fa-whatsapp mr-2 text-xl"></i>Chat via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-16">
        <h2 class="text-3xl font-bold mb-8">Produk Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition">
                <div class="h-48 bg-gray-100 flex items-center justify-center">
                    @if($related->image_url)
                    <img src="{{ asset('storage/' . $related->image_url) }}" alt="{{ $related->name }}" class="h-full w-full object-cover">
                    @else
                    <i class="fas fa-image text-6xl text-gray-400"></i>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg mb-2 truncate">{{ $related->name }}</h3>
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-gray-900">Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                        <a href="/product/{{ $related->product_id }}" wire:navigate class="border border-gray-900 text-gray-900 px-4 py-2 rounded hover:bg-gray-900 hover:text-white text-sm transition">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
