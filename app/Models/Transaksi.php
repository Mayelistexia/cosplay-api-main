<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
   use HasFactory;

    protected $fillable = [
        'pelanggan_id', 'product_id', 'tanggal_sewa', 'tanggal_kembali', 'total_harga', 'status'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
