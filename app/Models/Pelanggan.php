<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'PelangganID';
    protected $guarded = [];

    public function detail() {
        return $this->hasMany(DetailPenjualan::class, 'PenjualanID', 'PenjualanID');
    }
    
    public function pelanggan() {
        return $this->belongsTo(Pelanggan::class, 'PelangganID', 'PelangganID');
    }
}
