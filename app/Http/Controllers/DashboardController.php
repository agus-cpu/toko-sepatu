<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\PembelianItem;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total transaksi berdasarkan user login
        $totalTransaksi = Pembelian::where('user_id', Auth::id())->sum('total') ?? 0;

        // Hitung jumlah pembelian (berapa kali user melakukan transaksi)
        $jumlahPembelian = Pembelian::where('user_id', Auth::id())->count() ?? 0;

        // Hitung total item yang dibeli user
        $totalItem = PembelianItem::whereHas('pembelian', function ($q) {
            $q->where('user_id', Auth::id());
        })->sum('jumlah') ?? 0;

        return view('dashboard', compact('totalTransaksi', 'jumlahPembelian', 'totalItem'));
    }
}
