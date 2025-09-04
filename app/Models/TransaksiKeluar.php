<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiKeluar extends Model
{
    protected $fillable = [
        'no_transaksi',
        'tanggal_keluar',
        'barang_id',
        'tujuan',
        'jumlah_keluar',
        'harga_jual_satuan',
        'keterangan'
    ];

    public function barang() 
    {
        return $this->belongsTo(Barang::class);
    }
}
