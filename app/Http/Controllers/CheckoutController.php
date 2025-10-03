<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Menangani POST dari halaman keranjang untuk memulai proses checkout.
     */
    public function checkoutFromCart()
    {
        if (Cart::where('user_id', Auth::id())->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        return redirect()->route('checkout.show');
    }

    /**
     * Menampilkan halaman checkout yang berisi item dari keranjang.
     */
    public function show()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home');
        }

        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $totalPrice += $item->product->price * $item->quantity;
        }

        return view('public.checkout', compact('cartItems', 'totalPrice'));
    }

    /**
     * Memproses dan menyimpan pesanan ke database.
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:15',
            'payment_method' => 'required|in:cash,online',
        ]);

        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong.');
        }

        $totalPrice = 0;
        foreach ($cartItems as $item) {
            // Cek apakah stok mencukupi sebelum membuat pesanan
            if ($item->product->stock < $item->quantity) {
                return redirect()->route('cart.index')->with('error', 'Maaf, stok untuk produk "' . $item->product->name . '" tidak mencukupi.');
            }
            $totalPrice += $item->product->price * $item->quantity;
        }

        try {
            DB::beginTransaction();

            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => $totalPrice,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'shipping_address' => $request->address,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                // ===== LOGIKA PENGURANGAN STOK DITAMBAHKAN DI SINI =====
                $product = $item->product;
                $product->stock -= $item->quantity; // Kurangi stok
                $product->save(); // Simpan perubahan stok
                // =======================================================
            }

            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('order.success')->with('order', $order);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('checkout.show')->with('error', 'Terjadi kesalahan saat memproses pesanan Anda. Silakan coba lagi.');
        }
    }
}