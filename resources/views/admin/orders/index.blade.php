@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 sm:px-8">
    <div class="py-8">
        <div>
            <h2 class="text-2xl font-semibold leading-tight text-pink-800">Daftar Pesanan Masuk</h2>
        </div>

        <div class="overflow-x-auto bg-white rounded-lg shadow mt-6">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-pink-200 text-pink-800">
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">
                            ID Pesanan
                        </th>
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">
                            Nama Pelanggan
                        </th>
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">
                            Total
                        </th>
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th class="px-5 py-3 border-b-2 border-pink-300 text-left text-xs font-semibold uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="hover:bg-pink-50">
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                <p class="text-gray-900 whitespace-no-wrap font-semibold">#{{ $order->id }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">{{ $order->user->name }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                @php
                                    $statusClass = '';
                                    switch ($order->status) {
                                        case 'pending':
                                            $statusClass = 'bg-yellow-200 text-yellow-800';
                                            break;
                                        case 'processing':
                                            $statusClass = 'bg-blue-200 text-blue-800';
                                            break;
                                        case 'completed':
                                            $statusClass = 'bg-green-200 text-green-800';
                                            break;
                                        case 'cancelled':
                                            $statusClass = 'bg-red-200 text-red-800';
                                            break;
                                    }
                                @endphp
                                <span class="relative inline-block px-3 py-1 font-semibold leading-tight {{ $statusClass }} rounded-full">
                                    <span class="relative">{{ ucfirst($order->status) }}</span>
                                </span>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">{{ $order->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-pink-600 hover:text-pink-900">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 px-5 border-b border-gray-200">
                                <p class="text-gray-500">Belum ada pesanan yang masuk.</p>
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