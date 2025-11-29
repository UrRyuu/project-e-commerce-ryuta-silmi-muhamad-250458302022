<div>
    @if (session()->has('message'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('message') }}
    </div>
    @endif

    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <div class="flex-1 mr-4">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari produk..." class="w-full max-w-md px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500">
            </div>
            <button wire:click="createProduct" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">
                <i class="fas fa-plus mr-2"></i>Tambah Produk
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                    <tr>
                        <td class="px-6 py-4">{{ $product->product_id }}</td>
                        <td class="px-6 py-4">
                            <div class="font-semibold">{{ $product->name }}</div>
                            @if($product->is_best_seller)
                            <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Best Seller</span>
                            @endif
                            @if($product->is_new)
                            <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded ml-1">New</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $product->category->name }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="{{ $product->stock < 10 ? 'text-red-600 font-bold' : '' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $product->stock > 0 ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <button wire:click="editProduct({{ $product->product_id }})" class="text-blue-600 hover:text-blue-800 mr-3">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button wire:click="deleteProduct({{ $product->product_id }})" onclick="return confirm('Yakin hapus produk ini?')" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $products->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg w-full max-w-2xl max-h-screen overflow-y-auto">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-2xl font-bold">{{ $editMode ? 'Edit' : 'Tambah' }} Produk</h3>
                <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form wire:submit.prevent="saveProduct" class="p-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-gray-700 font-semibold mb-2">Nama Produk</label>
                        <input type="text" wire:model="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Kategori</label>
                        <select wire:model="category_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->category_id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Harga</label>
                        <input type="number" wire:model="price" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500">
                        @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Stok</label>
                        <input type="number" wire:model="stock" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500">
                        @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Gambar</label>
                        <input type="file" wire:model="image" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
                        @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-span-2">
                        <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                        <textarea wire:model="description" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500"></textarea>
                    </div>

                    <div class="col-span-2 flex gap-4">
                        <label class="flex items-center">
                            <input type="checkbox" wire:model="is_best_seller" class="mr-2">
                            <span class="text-gray-700">Best Seller</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" wire:model="is_new" class="mr-2">
                            <span class="text-gray-700">Produk Baru</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-4 mt-6">
                    <button type="button" wire:click="closeModal" class="px-6 py-2 border rounded-lg hover:bg-gray-100">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                        {{ $editMode ? 'Update' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>