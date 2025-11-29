<div class="min-h-screen flex items-center justify-center py-12 px-4 bg-white">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-lg shadow-lg p-8 border border-gray-200">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-900">Daftar Akun</h2>

            <form wire:submit.prevent="register">

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" wire:model="name"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                               focus:outline-none focus:border-black"
                        placeholder="Nama Anda">
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" wire:model="email"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                               focus:outline-none focus:border-black"
                        placeholder="email@example.com">
                    @error('email')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Nomor WhatsApp</label>
                    <input type="text" wire:model="phone"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                               focus:outline-none focus:border-black"
                        placeholder="08xxxxxxxxxx">
                    @error('phone')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Alamat</label>
                    <textarea rows="3" wire:model="address"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                               focus:outline-none focus:border-black"
                        placeholder="Alamat lengkap Anda"></textarea>
                    @error('address')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input type="password" wire:model="password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                               focus:outline-none focus:border-black"
                        placeholder="••••••••">
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Konfirmasi Password</label>
                    <input type="password" wire:model="password_confirmation"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                               focus:outline-none focus:border-black"
                        placeholder="••••••••">
                </div>

                <button type="submit"
                    class="w-full bg-black text-white py-3 rounded-lg font-semibold 
                           hover:bg-gray-800 transition">
                    Daftar Sekarang
                </button>

                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Sudah punya akun?
                        <a href="/login" wire:navigate class="text-black hover:underline font-semibold">
                            Login
                        </a>
                    </p>
                </div>

            </form>
        </div>
    </div>
</div>
