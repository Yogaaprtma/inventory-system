<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiKeluar;
use App\Models\TransaksiMasuk;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $stokMenipis = Barang::whereColumn('stok', '<=', 'minimum_stok')->get();
        $barangMasukBulanIni = TransaksiMasuk::whereMonth('tanggal_masuk', now()->month)
            ->whereYear('tanggal_masuk', now()->year)
            ->sum('jumlah_masuk');
        $barangKeluarBulanIni = TransaksiKeluar::whereMonth('tanggal_keluar', now()->month)
            ->whereYear('tanggal_keluar', now()->year)
            ->sum('jumlah_keluar');
        
        return view('dashboard', compact('totalBarang', 'stokMenipis', 'barangMasukBulanIni', 'barangKeluarBulanIni'));
    }
}
