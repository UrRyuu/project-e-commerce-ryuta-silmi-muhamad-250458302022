<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'BEKHOIR - Toko Muslim Terpercaya' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.4.1/dist/flowbite.min.js"></script>

    <!-- TYPED JS -->
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
</head>

<body class="bg-white text-gray-900">
    <nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-200">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <button class="p-2 rounded-lg hover:scale-105 active:scale-95 transition">
                    <img src="image/BE KHOIR.png" width="100" alt="Logo" class="pointer-events-none">
                </button>


                <div class="hidden md:flex items-center space-x-10">
                    <a href="/" wire:navigate
                        class="relative group text-gray-700 hover:text-gray-900 font-medium tracking-wide no-underline px-1 py-2">
                        Home
                        <span
                            class="absolute left-0 -bottom-0.5 h-[2px] w-0 bg-gray-900 rounded-full transition-all duration-300 group-hover:w-full"></span>
                    </a>

                    <a href="/catalog" wire:navigate
                        class="relative group text-gray-700 hover:text-gray-900 font-medium tracking-wide no-underline px-1 py-2">
                        Catalog
                        <span
                            class="absolute left-0 -bottom-0.5 h-[2px] w-0 bg-gray-900 rounded-full transition-all duration-300 group-hover:w-full"></span>
                    </a>

                    <a href="#about"
                        class="relative group text-gray-700 hover:text-gray-900 font-medium tracking-wide no-underline px-1 py-2">
                        About
                        <span
                            class="absolute left-0 -bottom-0.5 h-[2px] w-0 bg-gray-900 rounded-full transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </div>






                <div class="flex items-center space-x-5">
                    @auth
                        <a href="/cart" wire:navigate class="relative text-gray-900 hover:text-gray-600">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            @if ($cartCount ?? 0 > 0)
                                <span
                                    class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{ $cartCount }}</span>
                            @endif
                        </a>

                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center space-x-2 text-gray-900 hover:text-gray-600">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span class="hidden md:block">{{ auth()->user()->name }}</span>
                            </button>

                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 border border-gray-200">
                                @if (auth()->user()->isAdmin())
                                    <a href="/admin" wire:navigate class="block px-4 py-2 hover:bg-gray-100 text-gray-900">
                                        <i class="fas fa-tachometer-alt mr-2"></i>Admin Panel
                                    </a>
                                @endif
                                <a href="/dashboard" wire:navigate class="block px-4 py-2 hover:bg-gray-100 text-gray-900">
                                    <i class="fas fa-user mr-2"></i>Dashboard
                                </a>
                                <a href="/dashboard/orders" wire:navigate
                                    class="block px-4 py-2 hover:bg-gray-100 text-gray-900">
                                    <i class="fas fa-box mr-2"></i>Pesanan
                                </a>
                                <form method="POST" action="/logout">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/cart" wire:navigate class="relative text-gray-900 hover:text-gray-600">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            @if ($cartCount ?? 0 > 0)
                                <span
                                    class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <a href="/register" wire:navigate
                            class="px-5 py-2.5 bg-gray-900 text-white rounded-xl font-semibold text-sm
                            shadow-sm hover:bg-gray-800 hover:-translate-y-[2px] transition-all duration-200">
                            Register
                        </a>

                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-white text-gray-900 mt-16 border-t border-gray-200">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">BEKHOIR</h3>
                    <p class="text-gray-600">Toko Muslim Terpercaya dengan produk berkualitas</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Kontak</h3>
                    <p class="text-gray-600"><i class="fas fa-phone mr-2"></i>081234567890</p>
                    <p class="text-gray-600"><i class="fas fa-envelope mr-2"></i>info@bekhoir.com</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <a href="https://www.instagram.com/bekhoir?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="text-gray-600 hover:text-gray-900"><i
                                class="fab fa-instagram text-2xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-200 mt-8 pt-4 text-center text-gray-600">
                <p>&copy; 2024 BEKHOIR. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>

</html>
