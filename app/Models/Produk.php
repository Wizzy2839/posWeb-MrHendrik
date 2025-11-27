<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'ProdukID';
    protected $guarded = [];

    public function detail() {
        return $this->hasMany(DetailPenjualan::class, 'ProdukID', 'ProdukID');
    }
    
    public function pelanggan() {
        return $this->belongsTo(Pelanggan::class, 'PelangganID', 'PelangganID');
    }
}
