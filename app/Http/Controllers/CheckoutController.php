<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        // Cegah akses checkout jika keranjang kosong
        if(empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Keranjang Anda kosong.');
        }

        return view('shop.checkout', compact('cart'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        if(empty($cart)) {
            return redirect()->route('shop.index');
        }

        $validated = $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'no_hp'        => 'required|string|max:20',
            'alamat'       => 'required|string',
            'bukti_transfer'=> 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload bukti transfer
        $buktiPath = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        // Hitung total belanja dari session
        $totalHarga = 0;
        foreach($cart as $item) {
            $totalHarga += $item['harga'] * $item['jumlah'];
        }

        // 1. Simpan ke tabel orders
        $order = Order::create([
            'invoice_number' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
            'nama_pembeli'   => $validated['nama_pembeli'],
            'no_hp'          => $validated['no_hp'],
            'alamat'         => $validated['alamat'],
            'total_harga'    => $totalHarga,
            'bukti_transfer' => $buktiPath,
            'status'         => 'Pending',
        ]);

        // 2. Simpan ke tabel order_items
        foreach($cart as $id => $item) {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $id,
                'jumlah'       => $item['jumlah'],
                'harga_satuan' => $item['harga'],
                'subtotal'     => $item['harga'] * $item['jumlah'],
            ]);
        }

        // 3. Kosongkan session keranjang setelah berhasil
        session()->forget('cart');

        return redirect()->route('shop.index')->with('success', 'Pesanan berhasil dibuat! Invoice Anda: ' . $order->invoice_number . '. Admin akan segera memprosesnya.');
    }
}
