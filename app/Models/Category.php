<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Kalau nama tabel kamu di database adalah 'categories'
    protected $table = 'categories';

    // Field yang boleh diisi lewat create/update
    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    // Relasi: 1 kategori punya banyak produk
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
