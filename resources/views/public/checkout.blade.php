@extends('layouts.public')

@section('title', 'Checkout Keranjang - Toko Bunga Cantik')

@section('content')
    <div class="py-16 bg-pink-100">
        <div class="container mx-auto px-6">
            <h1 class="text-3xl font-bold text-center text-pink-800 mb-10">Checkout Pesanan</h1>

            <div class="flex flex-col lg:flex-row gap-8">
                <div class="lg:w-2/3">
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <h2 class="text-xl font-semibold text-pink-800 border-b pb-4 mb-4">Alamat Pengiriman</h2>
                        <form action="{{ route('checkout.placeOrder') }}" method="POST" id="order-form">
                            @csrf
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Nama
                                        Penerima</label>
                                    <input type="text" name="name" id="name" value="{{ Auth::user()->name }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 cursor-not-allowed focus:ring-0"
                                        readonly>
                                    <p class="mt-1 text-xs text-gray-500">Nama penerima sesuai dengan nama akun dan tidak
                                        bisa diubah.</p>
                                </div>
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700">Alamat
                                        Lengkap</label>
                                    <textarea name="address" id="address" rows="4"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500" required></textarea>
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700">Nomor
                                        Telepon</label>
                                    <input type="text" name="phone" id="phone"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500"
                                        required>
                                </div>

                                <div class="border-t pt-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                                    <div class="space-y-2">
                                        <label for="cash"
                                            class="flex items-center p-3 border rounded-md has-[:checked]:bg-pink-50 has-[:checked]:border-pink-500">
                                            <input type="radio" id="cash" name="payment_method" value="cash"
                                                class="h-4 w-4 text-pink-600 border-gray-300 focus:ring-pink-500" checked>
                                            <span class="ml-3 block text-sm font-medium text-gray-700">Bayar di Tempat
                                                (Cash)</span>
                                        </label>
                                        <label for="online"
                                            class="flex items-center p-3 border rounded-md has-[:checked]:bg-pink-50 has-[:checked]:border-pink-500">
                                            <input type="radio" id="online" name="payment_method" value="online"
                                                class="h-4 w-4 text-pink-600 border-gray-300 focus:ring-pink-500">
                                            <span class="ml-3 block text-sm font-medium text-gray-700">Pembayaran Online
                                                (Transfer)</span>
                                        </label>
                                    </div>
                                    @error('payment_method')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="lg:w-1/3">
                    <div class="bg-white p-6 rounded-lg shadow-md sticky top-24">
                        <h2 class="text-xl font-semibold text-pink-800 border-b pb-4 mb-4">Ringkasan Pesanan Anda</h2>
                        @forelse($cartItems as $item)
                            <div class="flex justify-between items-center text-sm text-gray-600 mb-2">
                                <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
                                <span class="font-semibold">Rp
                                    {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500">Tidak ada item dalam pesanan.</p>
                        @endforelse
                        <div class="flex justify-between font-bold text-lg border-t pt-4 mt-4">
                            <span>Total</span>
                            <span>Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                        <button type="submit" form="order-form"
                            class="mt-6 w-full bg-pink-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-700 transition-colors">
                            Konfirmasi Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
