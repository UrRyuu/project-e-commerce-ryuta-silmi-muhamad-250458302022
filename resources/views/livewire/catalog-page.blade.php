<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-900">Katalog Produk</h1>

    <!-- Filter & Search -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari produk..."
            class="w-full md:w-1/3 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-gray-700">

        <div class="flex gap-3 w-full md:w-auto">
            <select wire:model.live="categoryFilter"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-gray-700 w-full md:w-48">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->category_id }}">{{ $category->name }}</option>
                @endforeach
            </select>

            <select wire:model.live="sortBy"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-gray-700 w-full md:w-48">
                <option value="latest">Terbaru</option>
                <option value="price_asc">Harga Rendah → Tinggi</option>
                <option value="price_desc">Harga Tinggi → Rendah</option>
                <option value="name">Nama A–Z</option>
            </select>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div
                class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition group relative">

                @if ($product->is_new)
                    <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-0.5 rounded">Baru</span>
                @endif

                <div class="aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
                    @if ($product->image_url)
                        <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition">
                    @else
                        <i class="fas fa-image text-4xl text-gray-400"></i>
                    @endif
                </div>

                <div class="p-3">
                    <h3 class="font-semibold text-gray-900 text-sm mb-1 truncate">{{ $product->name }}</h3>
                    <p class="text-gray-800 font-bold text-base mb-2">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <span>{{ $product->category->name }}</span>
                        <span>Stok: {{ $product->stock }}</span>
                    </div>

                    <div class="flex gap-2">
                        <a href="/product/{{ $product->product_id }}" wire:navigate
                            class="flex-1 bg-gray-900 text-white py-1.5 rounded-lg text-sm text-center hover:bg-gray-700">
                            Detail
                        </a>
                        @auth
                            <button wire:click="$dispatch('addToCart', { productId: {{ $product->product_id }} })"
                                class="px-3 py-1.5 bg-gray-200 rounded-lg hover:bg-gray-300">
                                <i class="fas fa-cart-plus text-gray-800"></i>
                            </button>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                <i class="fas fa-box-open text-5xl mb-4"></i>
                <p class="text-lg">Produk tidak ditemukan</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>
