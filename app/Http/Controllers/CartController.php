<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('shop.cart', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);
        $jumlah = $request->jumlah;

        // Jika produk sudah ada di keranjang, tambahkan jumlahnya
        if(isset($cart[$product->id])) {
            $cart[$product->id]['jumlah'] += $jumlah;
        } else {
            // Jika belum ada, buat item baru di array cart
            $cart[$product->id] = [
                "nama_produk" => $product->nama_produk,
                "jumlah" => $jumlah,
                "harga" => $product->harga,
                "foto" => $product->foto
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart');
        
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}

