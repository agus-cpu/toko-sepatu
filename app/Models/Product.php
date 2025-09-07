<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Kalau nama tabel kamu di database 'produk'
    protected $table = 'produk';

    protected $fillable = [
        'nama',
        'harga',
        'deskripsi',
        'gambar',
        'category_id',
    ];

    // Relasi: 1 produk milik 1 kategori
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
