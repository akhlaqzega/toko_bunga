<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama (landing page) dengan beberapa produk.
     */
    public function index()
    {
        // Ambil 6 produk terbaru untuk ditampilkan di landing page
        $products = Product::latest()->take(6)->get();
        return view('public.landing', compact('products'));
    }

    /**
     * Menampilkan halaman katalog semua produk.
     */
    public function products()
    {
        // Ambil semua produk dengan pagination
        $products = Product::latest()->paginate(12);
        return view('public.products.index', compact('products'));
    }

    /**
     * Menampilkan halaman detail satu produk.
     */
    public function show(Product $product)
    {
        return view('public.products.show', compact('product'));
    }
}