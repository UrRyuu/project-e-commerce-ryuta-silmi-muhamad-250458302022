<div class="min-h-screen flex items-center justify-center py-12 px-4 bg-white">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-lg shadow-lg p-8 border border-gray-200">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-900">Login</h2>
            
            @if (session()->has('message'))
            <div class="bg-gray-100 border border-gray-300 text-gray-700 px-4 py-3 rounded mb-4">
                {{ session('message') }}
            </div>
            @endif

            <form wire:submit.prevent="login">
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" wire:model="email" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black"
                        placeholder="email@example.com">
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input type="password" wire:model="password" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black"
                        placeholder="••••••••">
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-6 flex items-center">
                    <input type="checkbox" wire:model="remember" id="remember" class="mr-2 border-gray-400">
                    <label for="remember" class="text-gray-700">Ingat Saya</label>
                </div>

                <button type="submit" 
                    class="w-full bg-black text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition">
                    Login
                </button>

                <div class="mt-6 text-center">
                    <p class="text-gray-600">Belum punya akun? 
                        <a href="/register" wire:navigate class="text-black hover:underline font-semibold">Daftar Sekarang</a>
                    </p>
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-300">
                <p class="text-sm text-gray-600 text-center mb-2">Demo Akun:</p>
                <div class="text-xs text-gray-500 text-center">
                    <p>Admin: admin@bekhoir.com / admin123</p>
                    <p>User: user@demo.com / user123</p>
                </div>
            </div>
        </div>
    </div>
</div>
