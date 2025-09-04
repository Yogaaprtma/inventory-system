<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'stok',
        'minimum_stok',
        'harga_beli',
        'harga_jual'
    ];

    public function transaksiMasuks()
    {
        return $this->hasMany(TransaksiMasuk::class);
    }

    public function transaksiKeluars()
    {
        return $this->hasMany(TransaksiKeluar::class);
    }
}
