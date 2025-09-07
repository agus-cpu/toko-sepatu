<?php

namespace App\Http\Controllers;

use App\Models\Pembelian; // ✅ gunakan model yang benar
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    // Menampilkan detail riwayat pesanan
    public function show($id)
    {
        $order = Pembelian::with(['user', 'items'])->findOrFail($id); // ✅ ambil relasi user & items
        return view('riwayat-detail', compact('order'));
    }
}
