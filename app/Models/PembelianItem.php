<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pembelian;

class PembelianItem extends Model
{
    protected $fillable = ['pembelian_id', 'nama_produk', 'harga', 'jumlah'];

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class);
    }
}
