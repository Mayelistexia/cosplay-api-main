<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Pelanggan extends Model
{
   
    use HasFactory,HasApiTokens;

    protected $fillable = ['nama', 'email', 'telepon', 'alamat'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
