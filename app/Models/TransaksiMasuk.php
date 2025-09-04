<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiMasuk extends Model
{
    protected $fillable = [
        'no_transaksi',
        'tanggal_masuk',
        'barang_id',
        'supplier',
        'jumlah_masuk',
        'harga_beli_satuan',
        'keterangan'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
