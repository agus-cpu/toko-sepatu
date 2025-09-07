<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelian;
use App\Models\PembelianItem;

class CheckoutController extends Controller
{
    public function form()
    {
        $keranjang = session('keranjang', []);
        $total = collect($keranjang)->sum(fn($item) => $item['harga'] * $item['jumlah']);
        return view('checkout', compact('keranjang', 'total'));
    }

    public function prosesCheckout(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'metode_pembayaran' => 'required',
            'bank' => 'nullable|string',
        ]);

        $keranjang = session('keranjang', []);
        $total = collect($keranjang)->sum(fn($item) => $item['harga'] * $item['jumlah']);
        $metodePembayaran = $validated['metode_pembayaran'];

        // Tambahkan kode unik 3 digit (001 - 999)
        $kodeUnik = rand(1, 999);

        $totalBelanja = $request->total; // pastikan ini dari keranjang
        $metodePembayaran = $request->metode_pembayaran;

        // Tentukan total bayar sesuai metode
        if (in_array($metodePembayaran, ['Transfer Bank', 'E-Wallet'])) {
            $totalBayar = $totalBelanja + $kodeUnik;
        } else { // COD atau metode lain
            $kodeUnik = null; // tidak pakai kode unik
            $totalBayar = $totalBelanja;
        }

        $pembelian = Pembelian::create([
            'nama' => auth()->user()->name,
            'alamat' => $validated['alamat'],
            'no_hp' => $validated['no_hp'],
            'produk' => json_encode($keranjang),
            'metode_pembayaran' =>   $validated['metode_pembayaran'],
            'bank' => $request->bank, // jika metode transfer
            'no_transaksi' => $validated['no_hp'] . ($request->bank ?? ''),
            'total' => collect($keranjang)->sum(fn($item) => $item['harga'] * $item['jumlah']),
            'kode_unik' => $kodeUnik,     // simpan kode unik
            'total_bayar' => $total + $kodeUnik, // simpan total + kode unik
        ]);

        foreach ($keranjang as $item) {
            $pembelian->items()->create([
                'nama_produk' => $item['nama'],
                'harga' => $item['harga'],
                'jumlah' => $item['jumlah'],
            ]);
        }

        session()->forget('keranjang');
        return redirect()->route('checkout.sukses', $pembelian->id);

    }

     public function sukses($id)
    {
        $pembelian = Pembelian::findOrFail($id);
        return view('checkout.sukses', compact('pembelian'));
    }

    public function riwayat()
    {
        $pembelian = Pembelian::with('items')->latest()->get();
        return view('riwayat', compact('pembelian'));
        
    }

    public function detail($id)
    {
        $pembelian = Pembelian::with('items')->findOrFail($id);
        return view('riwayat-detail', compact('pembelian'));
    }

}
