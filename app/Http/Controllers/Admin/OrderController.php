<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan beserta detail itemnya
    public function index()
    {
        $orders = Order::with('orderItems.product')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Mengubah status pesanan menjadi 'Sudah Bayar'
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Sudah Bayar'
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
