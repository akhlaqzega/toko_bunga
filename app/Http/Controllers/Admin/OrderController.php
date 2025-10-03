<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan.
     */
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail satu pesanan beserta item-itemnya.
     */
    public function show(Order $order)
    {
        $order->load('items.product');
        
        return view('admin.orders.show', compact('order'));
    }
    
    /**
     * Mengubah status pesanan.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);
        
        $order->update(['status' => $request->status]);
        
        return redirect()->route('admin.orders.show', $order)->with('success', 'Status pesanan berhasil diubah.');
    }
}