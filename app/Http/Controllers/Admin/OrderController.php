<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pembelian; // model transaksi yang sudah ada

class OrderController extends Controller
{
    public function index()
    {
        $orders = Pembelian::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Pembelian $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Pembelian $order)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,dikirim,selesai,batal',
        ]);

        $order->update(['status_pembayaran' => $request->status]);

        return redirect()->route('admin.orders.show', $order->id)
                         ->with('success', 'Status pesanan berhasil diperbarui');
    }

}
