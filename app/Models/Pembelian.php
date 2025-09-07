<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PembelianItem;
use App\Models\User; 

class Pembelian extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'produk',
        'metode_pembayaran',
        'bank',
        'no_transaksi',
        'total',
        'total_bayar',
        'status_pembayaran',
        'user_id', // pastikan ini ada di tabel pembelian
    ];

    public function items()
    {
        return $this->hasMany(PembelianItem::class);
    }

    // ⬇️ Tambahkan method ini
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
