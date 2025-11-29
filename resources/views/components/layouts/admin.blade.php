<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel - BEKHOIR' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @livewireStyles
</head>

<body class="bg-gray-50">
    <div class="flex h-screen">

        <aside class="w-64 bg-white text-gray-700 border-r border-gray-200">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-900">BEKHOIR Admin</h1>
                <p class="text-gray-500 text-sm">Panel Administrator</p>
            </div>

            <nav class="mt-6 text-gray-700">
                <a href="/admin" wire:navigate
                    class="flex items-center px-6 py-3 hover:bg-gray-100 hover:text-gray-900 {{ request()->is('admin') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                </a>
                <a href="/admin/products" wire:navigate
                    class="flex items-center px-6 py-3 hover:bg-gray-100 hover:text-gray-900 {{ request()->is('admin/products') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : '' }}">
                    <i class="fas fa-box mr-3"></i>Produk
                </a>
                <a href="/admin/categories" wire:navigate
                    class="flex items-center px-6 py-3 hover:bg-gray-100 hover:text-gray-900 
    {{ request()->is('admin/categories') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : '' }}">
                    <i class="fas fa-tags mr-3"></i>Kategori
                </a>
                <a href="/admin/orders" wire:navigate
                    class="flex items-center px-6 py-3 hover:bg-gray-100 hover:text-gray-900 {{ request()->is('admin/orders') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : '' }}">
                    <i class="fas fa-shopping-cart mr-3"></i>Pesanan
                </a>
                <a href="/admin/users" wire:navigate
                    class="flex items-center px-6 py-3 hover:bg-gray-100 hover:text-gray-900 {{ request()->is('admin/users') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : '' }}">
                    <i class="fas fa-users mr-3"></i>Pengguna
                </a>
                <a href="/admin/vouchers" wire:navigate
                    class="flex items-center px-6 py-3 hover:bg-gray-100 hover:text-gray-900 {{ request()->is('admin/vouchers') ? 'bg-blue-50 text-blue-600 border-l-4 border-blue-600' : '' }}">
                    <i class="fas fa-ticket-alt mr-3"></i>Voucher
                </a>

                <div class="border-t border-gray-200 my-4"></div>

                <a href="/" wire:navigate
                    class="flex items-center px-6 py-3 hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-home mr-3"></i>Ke Website
                </a>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center px-6 py-3 hover:bg-gray-100 hover:text-gray-900 text-left text-gray-700">
                        <i class="fas fa-sign-out-alt mr-3"></i>Logout
                    </button>
                </form>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <h2 class="text-2xl font-bold text-gray-900">{{ $header ?? 'Dashboard' }}</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">{{ auth()->user()->name }}</span>
                        <div
                            class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>
