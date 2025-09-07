<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // import model Product

class ProdukController extends Controller
{
    public function index()
    {
        // Ambil semua produk dari database
        $produk = \App\Models\Product::all();

        return view('sepatu', compact('produk'));
    }

    public function show($id)
    {
        $produk = \App\Models\Product::findOrFail($id);
        return view('produk_detail', compact('produk'));
    }


    public function checkout()
    {
        $keranjang = session()->get('keranjang', []);

        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return view('checkout', compact('keranjang', 'total'));
    }

    public function cari(Request $request)
    {
        $q = $request->input('q');

        // Cari dari database
        $produk = Product::where('nama', 'LIKE', "%{$q}%")
            ->orWhere('deskripsi', 'LIKE', "%{$q}%")
            ->get();

        return view('produk.cari', compact('produk', 'q'));
    }
}
