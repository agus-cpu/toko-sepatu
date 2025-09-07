<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SepatuController extends Controller
{
	public function index()
    {
        return view('sepatu.index');
    }
    
        public function cari(Request $request)
    {
        $keyword = $request->q;

        // Ambil data berdasarkan nama atau deskripsi
        $produk = Sepatu::where('nama', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%")
            ->get();

        return view('sepatu.hasil', compact('produk', 'keyword'));
    }
}
