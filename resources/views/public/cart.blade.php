@extends('layouts.public')

@section('title', 'Keranjang Belanja')

@section('content')
    <div class="py-16 bg-pink-100">
        <div class="container mx-auto px-6">

            @if ($cartItems->count() > 0)
                <p class="text-center text-gray-600 mb-10">Periksa kembali pesanan Anda sebelum melanjutkan.</p>
            @endif

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6"
                    role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @if ($cartItems->count() > 0)
                <div class="flex flex-col lg:flex-row gap-8">
                    <div class="lg:w-2/3">
                        <div class="bg-white rounded-lg shadow-md">
                            @foreach ($cartItems as $item)
                                <div class="flex items-center p-4 border-b cart-item"
                                    data-price="{{ $item->product->price }}" data-id="{{ $item->id }}">
                                    <img src="{{ $item->product->image_url ? (Str::startsWith($item->product->image_url, 'products/') ? Storage::url($item->product->image_url) : asset($item->product->image_url)) : 'https://via.placeholder.com/150' }}"
                                        alt="{{ $item->product->name }}" class="w-24 h-24 object-cover rounded-md">
                                    <div class="flex-grow ml-4">
                                        <a href="{{ route('products.show', $item->product->id) }}"
                                            class="font-bold text-lg text-pink-700 hover:underline">{{ $item->product->name }}</a>
                                        <p class="text-gray-600">Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                        </p>

                                        <div class="flex items-center mt-2">
                                            <button type="button"
                                                class="quantity-btn minus-btn text-lg font-bold text-pink-600 px-2 rounded-l-md border border-gray-300 hover:bg-pink-100">-</button>
                                            <input type="text" readonly value="{{ $item->quantity }}"
                                                class="w-12 border-t border-b border-gray-300 text-center item-quantity">
                                            <button type="button"
                                                class="quantity-btn plus-btn text-lg font-bold text-pink-600 px-2 rounded-r-md border border-gray-300 hover:bg-pink-100">+</button>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-gray-800 item-total">Rp
                                            {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus item ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="mt-2 text-sm text-red-500 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6">
                            <a href="{{ route('products.index') }}"
                                class="text-pink-600 hover:text-pink-800 font-semibold transition-colors">
                                &larr; Tambah Pesanan Lain
                            </a>
                        </div>
                    </div>

                    <div class="lg:w-1/3">
                        <div class="bg-white p-6 rounded-lg shadow-md sticky top-24">
                            <h2 class="text-xl font-semibold text-pink-800 border-b pb-4 mb-4">Ringkasan Pesanan</h2>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold" id="subtotal">Rp
                                    {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between mb-4">
                                <span class="text-gray-600">Biaya Pengiriman</span>
                                <span class="font-semibold">Akan dihitung</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg border-t pt-4">
                                <span>Total</span>
                                <span id="total">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>
                            <form action="{{ route('checkout.fromCart') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="mt-6 w-full bg-pink-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-700 transition-colors">
                                    Lanjutkan ke Checkout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white text-center p-10 rounded-lg shadow-md max-w-lg mx-auto">
                    <h2 class="text-2xl font-semibold text-pink-700">Keranjang Anda Kosong</h2>
                    <p class="text-gray-600 mt-2">Sepertinya Anda belum menambahkan produk apa pun.</p>
                    <a href="{{ route('products.index') }}"
                        class="mt-6 inline-block bg-pink-600 text-white font-bold py-3 px-8 rounded-full hover:bg-pink-700 transition-colors">
                        Mulai Belanja
                    </a>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const subtotalEl = document.getElementById('subtotal');
                const totalEl = document.getElementById('total');

                function formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0
                    }).format(number).replace('Rp', 'Rp ');
                }

                // Fungsi untuk mengirim update ke server via AJAX (dibuat 'debounce' agar tidak terlalu sering)
                const updateCartOnServer = debounce(function(cartId, quantity) {
                    fetch(`/cart/${cartId}`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },
                        body: JSON.stringify({
                            quantity: quantity
                        })
                    }).then(response => response.json()).catch(error => console.error('Error:', error));
                }, 500); // Tunggu 500ms setelah user berhenti klik sebelum mengirim

                function updateTotals() {
                    let subtotal = 0;
                    document.querySelectorAll('.cart-item').forEach(item => {
                        const price = parseFloat(item.dataset.price);
                        const quantity = parseInt(item.querySelector('.item-quantity').value);
                        const itemTotal = price * quantity;

                        item.querySelector('.item-total').textContent = formatRupiah(itemTotal);
                        subtotal += itemTotal;
                    });

                    subtotalEl.textContent = formatRupiah(subtotal);
                    totalEl.textContent = formatRupiah(subtotal);
                }

                document.querySelectorAll('.quantity-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        const cartItem = this.closest('.cart-item');
                        const quantityInput = cartItem.querySelector('.item-quantity');
                        let currentQuantity = parseInt(quantityInput.value);

                        if (this.classList.contains('plus-btn')) {
                            currentQuantity++;
                        } else if (this.classList.contains('minus-btn') && currentQuantity > 1) {
                            currentQuantity--;
                        }

                        quantityInput.value = currentQuantity;
                        updateTotals();

                        // Panggil fungsi untuk update ke server
                        const cartId = cartItem.dataset.id;
                        updateCartOnServer(cartId, currentQuantity);
                    });
                });

                // Helper function for debounce
                function debounce(func, wait) {
                    let timeout;
                    return function(...args) {
                        const context = this;
                        clearTimeout(timeout);
                        timeout = setTimeout(() => func.apply(context, args), wait);
                    };
                }
            });
        </script>
    @endpush
@endsection
