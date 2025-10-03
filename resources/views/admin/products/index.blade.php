@extends('layouts.admin')

@section('content')
    <div>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-pink-800">Manajemen Produk</h1>
            <a href="{{ route('admin.products.create') }}"
               class="inline-block px-5 py-2 text-white bg-pink-600 rounded-lg shadow-md hover:bg-pink-700 transition-colors">
                + Tambah Produk Baru
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p class="font-bold">Sukses!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-pink-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-pink-800 uppercase tracking-wider">
                                Gambar
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-pink-800 uppercase tracking-wider">
                                Nama Produk
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-pink-800 uppercase tracking-wider">
                                Harga
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-pink-800 uppercase tracking-wider">
                                Stok
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-pink-800 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($products as $product)
                            <tr class="hover:bg-pink-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($product->image_url)
                                        @if (Str::startsWith($product->image_url, 'products/'))
                                            <img src="{{ Storage::url($product->image_url) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded-md">
                                        @else
                                            <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded-md">
                                        @endif
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded-md flex items-center justify-center">
                                            <span class="text-xs text-gray-500">No Image</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">{{ $product->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-800">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-800">{{ $product->stock }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end items-center space-x-4">
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                           class="text-yellow-600 hover:text-yellow-900 transition-colors">Edit</a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 transition-colors">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 px-6">
                                    <p class="text-gray-500">Belum ada produk. Silakan tambahkan produk baru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection