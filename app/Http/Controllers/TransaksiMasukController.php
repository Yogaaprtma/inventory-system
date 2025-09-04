<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use App\Models\TransaksiMasuk;
use Illuminate\Support\Facades\DB;

class TransaksiMasukController extends Controller
{
    public function index()
    {
        $transaksiMasuks = TransaksiMasuk::with('barang')->get();
        $barangs = Barang::all();
        return view('transaksi-masuk.index', compact('transaksiMasuks', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_transaksi' => 'required|unique:transaksi_masuks',
            'tanggal_masuk' => 'required|date',
            'barang_id' => 'required|exists:barangs,id',
            'supplier' => 'required',
            'jumlah_masuk' => 'required|integer|min:1',
            'harga_beli_satuan' => 'required|numeric|min:0',
            'keterangan' => 'nullable',
        ]);

        DB::beginTransaction();
        try {
            $barang = Barang::findOrFail($request->barang_id);
            $barang->stok += $request->jumlah_masuk;
            $barang->save();

            TransaksiMasuk::create($request->all());
            DB::commit();
            return redirect()->route('transaksi-masuk.index')->with('success', 'Transaksi masuk berhasil tersimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan transaksi.']);
        }
    }
}