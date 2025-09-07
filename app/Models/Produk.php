<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk'; // sesuaikan dengan nama tabel
    protected $fillable = ['nama', 'deskripsi', 'harga', 'gambar'];
}
