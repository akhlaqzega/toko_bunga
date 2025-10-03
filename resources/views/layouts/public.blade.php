<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toko Bunga Cantik')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:700,900|inter:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Menambahkan font kustom ke Tailwind */
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="antialiased bg-pink-50 font-sans">
    <div class="min-h-screen flex flex-col">
        <header class="bg-pink-600 text-white shadow-lg sticky top-0 z-20 transition-all duration-300">
            <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
                <a href="{{ route('home') }}" class="text-2xl font-serif tracking-wider">
                    🌸 Toko Bunga
                </a>
                <div class="flex items-center space-x-6 text-sm font-semibold tracking-wide">
                    <a href="{{ route('products.index') }}" class="hover:text-pink-200 transition-colors duration-300">KOLEKSI</a>
                    <a href="{{ route('cart.index') }}" class="hover:text-pink-200 transition-colors duration-300">KERANJANG</a>
                    
                    @auth
                        <a href="{{ route('orders.my') }}" class="hover:text-pink-200 transition-colors duration-300">PESANAN SAYA</a>
                        
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="focus:outline-none rounded-full transition-transform duration-300 hover:scale-110">
                                @php
                                    $nameParts = explode(' ', Auth::user()->name);
                                    $initials = count($nameParts) > 1
                                        ? strtoupper(substr($nameParts[0], 0, 1) . substr(end($nameParts), 0, 1))
                                        : strtoupper(substr($nameParts[0], 0, 2));
                                @endphp
                                <div class="w-9 h-9 rounded-full bg-pink-600 flex items-center justify-center text-sm font-bold border-2 border-pink-400">
                                    {{ $initials }}
                                </div>
                            </button>

                            <div x-show="open" 
                                 @click.away="open = false" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-2xl py-2 z-20"
                                 style="display: none;">
                                
                                <div class="px-4 py-2 border-b">
                                    <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-pink-50 hover:text-pink-700 transition-colors">Pengaturan Profil</a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-pink-50 hover:text-pink-700 transition-colors">
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        </div>

                    @else
                        <a href="{{ route('login') }}" class="hover:text-pink-200 transition-colors duration-300">LOG IN</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-pink-600 px-4 py-2 rounded-full hover:bg-pink-500 transition-colors duration-300">REGISTER</a>
                        @endif
                    @endauth
                </div>
            </nav>
        </header>

        <main class="flex-grow">
            @yield('content')
        </main>

        <footer class="bg-pink-800 text-pink-200 py-8">
            <div class="container mx-auto text-center text-sm">
                <p>&copy; {{ date('Y') }} Toko Bunga Cantik. Dibangun dengan Penuh Cinta.</p>
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>