@extends('layouts.public')

@section('title', 'Riwayat Pesanan Saya')

@section('content')
<div class="py-16 bg-pink-100">
    <div class="container mx-auto px-6">
        <h1 class="text-3xl font-bold text-center text-pink-800 mb-10">Riwayat Pesanan Saya</h1>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-pink-200 text-pink-800">
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">ID Pesanan</th>
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">Tanggal</th>
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">Total</th>
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="hover:bg-pink-50">
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                <p class="text-gray-900 whitespace-no-wrap font-semibold">#{{ $order->id }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">{{ $order->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                @php
                                    $statusClass = '';
                                    switch ($order->status) {
                                        case 'pending': $statusClass = 'bg-yellow-200 text-yellow-800'; break;
                                        case 'processing': $statusClass = 'bg-blue-200 text-blue-800'; break;
                                        case 'completed': $statusClass = 'bg-green-200 text-green-800'; break;
                                        case 'cancelled': $statusClass = 'bg-red-200 text-red-800'; break;
                                    }
                                @endphp
                                <span class="relative inline-block px-3 py-1 font-semibold leading-tight {{ $statusClass }} rounded-full">
                                    <span class="relative">{{ ucfirst($order->status) }}</span>
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-10 px-5">
                                <p class="text-gray-500">Anda belum memiliki riwayat pesanan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-5 py-5 bg-white border-t flex flex-col xs:flex-row items-center xs:justify-between">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection