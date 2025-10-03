<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total produk
        $totalProducts = Product::count();

        // Menghitung total pesanan
        $totalOrders = Order::count();

        // Menghitung total pendapatan dari pesanan yang sudah 'completed'
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        
        // Mengambil 5 pesanan terbaru
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        // Kirim semua data ke view
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'recentOrders'
        ));
    }
}