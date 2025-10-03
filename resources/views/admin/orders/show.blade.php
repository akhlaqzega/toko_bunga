@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold leading-tight text-pink-800">Detail Pesanan #{{ $order->id }}</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-pink-600 hover:text-pink-800">&larr; Kembali ke Daftar Pesanan</a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2">
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h3 class="text-lg font-semibold text-pink-700 border-b pb-2 mb-4">Item yang Dipesan</h3>
                <table class="min-w-full">
                    <tbody>
                        {{-- Melakukan perulangan pada item di dalam $order --}}
                        @foreach($order->items as $item)
                        <tr class="border-b">
                            <td class="py-3">
                                <p class="font-semibold">{{ $item->product->name }}</p>
                                <p class="text-sm text-gray-600">Harga: Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </td>
                            <td class="py-3 text-center">x {{ $item->quantity }}</td>
                            <td class="py-3 text-right font-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr class="font-bold text-lg">
                            <td colspan="2" class="py-3 text-right">Total:</td>
                            <td class="py-3 text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="md:col-span-1">
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h3 class="text-lg font-semibold text-pink-700 border-b pb-2 mb-4">Detail Pelanggan</h3>
                <p><strong>Nama:</strong> {{ $order->user->name }}</p>
                <p><strong>Email:</strong> {{ $order->user->email }}</p>
                <p class="mt-4"><strong>Alamat Pengiriman:</strong></p>
                <p class="text-gray-600">{{ $order->shipping_address }}</p>
                 <p class="mt-4"><strong>Metode Pembayaran:</strong></p>
                <p class="text-gray-600 font-semibold">{{ ucfirst($order->payment_method) }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-pink-700 border-b pb-2 mb-4">Ubah Status Pesanan</h3>
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select id="status" name="status" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-pink-500 focus:border-pink-500 sm:text-sm">
                        <option value="pending" @if($order->status == 'pending') selected @endif>Pending</option>
                        <option value="processing" @if($order->status == 'processing') selected @endif>Processing</option>
                        <option value="completed" @if($order->status == 'completed') selected @endif>Completed</option>
                        <option value="cancelled" @if($order->status == 'cancelled') selected @endif>Cancelled</option>
                    </select>
                    <button type="submit" class="mt-4 w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection