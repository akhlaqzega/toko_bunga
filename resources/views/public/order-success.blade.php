@extends('layouts.public')

@section('title', 'Pesanan Berhasil - Toko Bunga Cantik')

@section('content')
<div class="py-24 bg-pink-100">
    <div class="container mx-auto px-6 text-center">
        <div class="bg-white p-10 rounded-lg shadow-lg max-w-md mx-auto">
            <svg class="w-16 h-16 text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h1 class="text-3xl font-bold text-pink-800">Terima Kasih!</h1>

            {{-- Menampilkan nomor order jika ada di session --}}
            @if(session('order'))
                <p class="text-gray-600 mt-2">Pesanan Anda dengan nomor <strong>#{{ session('order')->id }}</strong> telah berhasil kami terima.</p>
            @endif

            <p class="text-gray-600 mt-1">Kami akan segera memprosesnya.</p>
            <a href="{{ route('home') }}" class="mt-8 inline-block bg-pink-600 text-white font-bold py-3 px-8 rounded-full hover:bg-pink-700 transition-colors">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection