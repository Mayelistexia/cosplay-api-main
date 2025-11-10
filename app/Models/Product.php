<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
     use HasFactory;

    protected $fillable = ['nama_produk', 'kategori', 'deskripsi', 'stok', 'harga_sewa', 'gambar'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
