@extends('layouts.public')

@section('title', $product->name . ' - Toko Bunga Cantik')

@section('content')
    <div class="py-12 bg-pink-50">
        <div class="container mx-auto px-6">
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <div class="flex flex-col lg:flex-row gap-8">
                    <div class="lg:w-1/2">
                        <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg">
                            @if ($product->image_url)
                                @if (Str::startsWith($product->image_url, 'products/'))
                                    <img src="{{ Storage::url($product->image_url) }}" alt="{{ $product->name }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}"
                                        class="w-full h-full object-cover">
                                @endif
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500">No Image Available</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="lg:w-1/2 flex flex-col justify-center">
                        <h1 class="text-4xl font-bold text-pink-800 mb-4">{{ $product->name }}</h1>
                        <div class="flex items-center mb-4">
                            <span class="text-3xl font-bold text-pink-600">Rp
                                {{ number_format($product->price, 0, ',', '.') }}</span>
                            @if ($product->stock > 0)
                                {{-- Menampilkan jumlah stok yang tersisa --}}
                                <span
                                    class="ml-4 bg-green-200 text-green-800 text-sm font-semibold px-3 py-1 rounded-full">Sisa
                                    Stok: {{ $product->stock }}</span>
                            @else
                                <span class="ml-4 bg-red-200 text-red-800 text-sm font-semibold px-3 py-1 rounded-full">Stok
                                    Habis</span>
                            @endif
                        </div>
                        <p class="text-gray-600 text-lg leading-relaxed mb-6">{{ $product->description }}</p>

                        @auth
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="flex items-center mb-6">
                                    <label for="quantity" class="mr-4 text-gray-700 font-semibold">Jumlah:</label>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1"
                                        max="{{ $product->stock }}"
                                        class="w-20 border border-gray-300 rounded-md p-2 text-center focus:ring-pink-500 focus:border-pink-500">
                                </div>
                                <button type="submit"
                                    class="w-full bg-pink-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-700 transition-colors disabled:bg-pink-300"
                                    @if ($product->stock <= 0) disabled @endif>
                                    + Tambah ke Keranjang
                                </button>
                            </form>
                        @endauth

                        @guest
                            <div class="mt-6 text-center border-t pt-6">
                                <a href="{{ route('login') }}"
                                    class="w-full inline-block bg-pink-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-700 transition-colors">
                                    Login untuk Membeli
                                </a>
                                <p class="mt-2 text-sm text-gray-600">Anda harus login untuk membeli atau menambah ke keranjang.
                                </p>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
