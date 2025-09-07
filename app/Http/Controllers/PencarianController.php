<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class PencarianController extends Controller
{
    public function cari(Request $request)
    {
        $keyword = $request->input('q');

        $produk = Produk::where('nama', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%")
            ->get();

        return view('pencarian', compact('produk', 'keyword'));
    }
}
