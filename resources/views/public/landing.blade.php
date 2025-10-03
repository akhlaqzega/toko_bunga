@extends('layouts.public')

@section('content')
    <section class="bg-pink-200 text-center py-20">
        <div class="container mx-auto">
            <h1 class="text-5xl font-extrabold text-pink-800">Keindahan Bunga untuk Setiap Momen</h1>
            <p class="mt-4 text-xl text-pink-700">Temukan rangkaian bunga sempurna untuk orang terkasih.</p>
            <a href="{{ route('products.index') }}"
                class="mt-8 inline-block bg-pink-600 text-white font-bold py-3 px-8 rounded-full hover:bg-pink-700 transition-colors">
                Lihat Semua Koleksi
            </a>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-pink-800 mb-10">Produk Unggulan Kami</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($products as $product)
                    <div
                        class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform">
                        <a href="{{ route('products.show', $product->id) }}">
                            @if ($product->image_url)
                                @if (Str::startsWith($product->image_url, 'products/'))
                                    <img class="h-64 w-full object-cover" src="{{ Storage::url($product->image_url) }}"
                                        alt="{{ $product->name }}">
                                @else
                                    <img class="h-64 w-full object-cover" src="{{ asset($product->image_url) }}"
                                        alt="{{ $product->name }}">
                                @endif
                            @else
                                <div class="h-64 w-full bg-gray-200 flex items-center justify-center"><span
                                        class="text-gray-500">No Image</span></div>
                            @endif
                        </a>
                        <div class="p-6">
                            <h3 class="font-bold text-xl mb-2 text-pink-700">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-base mb-4 truncate">{{ $product->description }}</p>
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xl text-pink-600">Rp
                                    {{ number_format($product->price, 0, ',', '.') }}</span>
                                <a href="{{ route('products.show', $product->id) }}"
                                    class="bg-pink-500 text-white font-bold py-2 px-4 rounded-full hover:bg-pink-600 transition-colors">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-3 text-center text-gray-500">Produk unggulan akan segera hadir.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
