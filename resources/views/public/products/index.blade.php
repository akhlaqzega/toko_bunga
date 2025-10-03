@extends('layouts.public')

@section('title', 'Koleksi Bunga - Toko Bunga Cantik')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-pink-50 to-rose-50 py-12">
        <!-- Header Section -->
        <div class="container mx-auto px-4 mb-12">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-pink-500 to-rose-500 rounded-full mb-6 shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                    </svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-pink-700 to-rose-700 bg-clip-text text-transparent mb-4">
                    Koleksi Bunga Eksklusif
                </h1>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Temukan keindahan dalam setiap kelopak. Koleksi bunga terbaik pilihan untuk moment spesial Anda.
                </p>
                
                <!-- Decorative Elements -->
                <div class="flex justify-center space-x-2 mt-6">
                    <div class="w-3 h-3 bg-pink-400 rounded-full animate-bounce"></div>
                    <div class="w-3 h-3 bg-rose-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                    <div class="w-3 h-3 bg-pink-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse($products as $product)
                    <div class="group bg-white rounded-3xl shadow-xl overflow-hidden transform transition-all duration-500 hover:scale-105 hover:shadow-2xl border-2 border-white hover:border-pink-100">
                        <!-- Image Container -->
                        <div class="relative overflow-hidden h-72">
                            <a href="{{ route('products.show', $product->id) }}">
                                @if ($product->image_url)
                                    @if (Str::startsWith($product->image_url, 'products/'))
                                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                                             src="{{ Storage::url($product->image_url) }}" 
                                             alt="{{ $product->name }}">
                                    @else
                                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                                             src="{{ asset($product->image_url) }}" 
                                             alt="{{ $product->name }}">
                                    @endif
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-pink-100 to-rose-100 flex items-center justify-center">
                                        <div class="text-center">
                                            <svg class="w-16 h-16 text-pink-300 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                                            </svg>
                                            <span class="text-pink-400 font-medium">No Image</span>
                                        </div>
                                    </div>
                                @endif
                            </a>
                            
                            <!-- Stock Badge -->
                            <div class="absolute top-4 right-4">
                                @if ($product->stock > 0)
                                    <span class="bg-gradient-to-r from-green-500 to-emerald-600 text-white text-xs font-bold px-3 py-2 rounded-full shadow-lg flex items-center space-x-1">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Tersedia</span>
                                    </span>
                                @else
                                    <span class="bg-gradient-to-r from-red-500 to-pink-600 text-white text-xs font-bold px-3 py-2 rounded-full shadow-lg flex items-center space-x-1">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Habis</span>
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Overlay Effect -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>

                        <!-- Content Container -->
                        <div class="p-6 relative">
                            <!-- Favorite Button -->
                            <button class="absolute -top-5 right-6 bg-white p-3 rounded-full shadow-lg text-gray-400 hover:text-rose-500 transition-all duration-300 hover:scale-110">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </button>

                            <h3 class="font-bold text-xl mb-3 text-gray-800 group-hover:text-pink-700 transition-colors duration-300 line-clamp-1">
                                {{ $product->name }}
                            </h3>
                            
                            <!-- Price -->
                            <div class="mb-4">
                                <span class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-rose-600 bg-clip-text text-transparent">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Action Button -->
                            <a href="{{ route('products.show', $product->id) }}"
                               class="w-full bg-gradient-to-r from-pink-500 to-rose-500 text-white font-semibold py-3 px-6 rounded-xl hover:from-pink-600 hover:to-rose-600 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center justify-center space-x-2 group/btn">
                                <svg class="w-4 h-4 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <span>Lihat Detail</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <!-- Empty State -->
                    <div class="col-span-4 text-center py-16">
                        <div class="inline-block p-6 bg-gradient-to-br from-pink-50 to-rose-50 rounded-3xl shadow-lg mb-6">
                            <svg class="w-20 h-20 text-pink-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-700 mb-3">Koleksi Segera Hadir</h3>
                        <p class="text-gray-500 max-w-md mx-auto">Kami sedang menyiapkan koleksi bunga terbaik untuk Anda. Pantau terus update terbaru kami!</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-16 flex justify-center">
                    <div class="bg-white rounded-2xl shadow-lg p-4">
                        {{ $products->links() }}
                    </div>
                </div>
            @endif
        </div>

        <!-- Floating Action Button -->
        <div class="fixed bottom-8 right-8 z-10">
            <button class="bg-gradient-to-r from-pink-500 to-rose-500 text-white p-4 rounded-2xl shadow-2xl hover:shadow-3xl transition-all duration-300 transform hover:scale-110 group">
                <svg class="w-6 h-6 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>
        </div>
    </div>

    <style>
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .shadow-3xl {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        /* Custom pagination styles */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }
        
        .pagination li {
            display: inline-block;
        }
        
        .pagination a, .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0 0.5rem;
            border-radius: 0.75rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .pagination a {
            background: white;
            color: #9ca3af;
            border: 1px solid #e5e7eb;
        }
        
        .pagination a:hover {
            background: #fdf2f8;
            color: #ec4899;
            border-color: #fbcfe8;
        }
        
        .pagination .active span {
            background: linear-gradient(135deg, #ec4899, #f43f5e);
            color: white;
            border: none;
        }
    </style>
@endsection