<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        // Menampilkan semua produk di halaman utama
        $products = Product::latest()->get();
        return view('shop.index', compact('products'));
    }

    public function show(Product $product)
    {
        // Menampilkan detail satu produk
        return view('shop.show', compact('product'));
    }
}
