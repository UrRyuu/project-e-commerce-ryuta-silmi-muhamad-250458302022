<div>
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <div class="flex-1 mr-4">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari kategori..."
                    class="w-full max-w-md px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500">
            </div>
            <button wire:click="createCategory"
                class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">
                <i class="fas fa-plus mr-2"></i> Tambah Kategori
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($categories as $category)
                        <tr>
                            <td class="px-6 py-4">{{ $category->category_id }}</td>
                            <td class="px-6 py-4 font-semibold">{{ $category->name }}</td>
                            <td class="px-6 py-4">{{ $category->description }}</td>
                            <td class="px-6 py-4">
                                <button wire:click="editCategory({{ $category->id }})"
                                    class="text-blue-600 hover:text-blue-800 mr-3">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button wire:click="deleteCategory({{ $category->id }})"
                                    onclick="return confirm('Yakin hapus kategori ini?')"
                                    class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Tidak ada kategori</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $categories->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if ($showModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg w-full max-w-xl max-h-screen overflow-y-auto">
                <div class="p-6 border-b flex justify-between items-center">
                    <h3 class="text-2xl font-bold">{{ $editMode ? 'Edit' : 'Tambah' }} Kategori</h3>
                    <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>

                <form wire:submit.prevent="saveCategory" class="p-6">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Nama Kategori</label>
                        <input type="text" wire:model="name"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500">
                        @error('name')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                        <textarea wire:model="description" rows="4"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-emerald-500"></textarea>
                    </div>

                    <div class="flex justify-end gap-4 mt-6">
                        <button type="button" wire:click="closeModal"
                            class="px-6 py-2 border rounded-lg hover:bg-gray-100">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                            {{ $editMode ? 'Update' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
