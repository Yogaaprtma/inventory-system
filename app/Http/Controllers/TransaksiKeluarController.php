<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use App\Models\TransaksiKeluar;
use Illuminate\Support\Facades\DB;

class TransaksiKeluarController extends Controller
{
    public function index()
    {
        $transaksiKeluars = TransaksiKeluar::with('barang')->get();
        $barangs = Barang::all();
        return view('transaksi-keluar.index', compact('transaksiKeluars', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_transaksi' => 'required|unique:transaksi_keluars',
            'tanggal_keluar' => 'required|date',
            'barang_id' => 'required|exists:barangs,id',
            'tujuan' => 'required',
            'jumlah_keluar' => 'required|integer|min:1',
            'harga_jual_satuan' => 'required|numeric|min:0',
            'keterangan' => 'nullable',
        ]);

        DB::beginTransaction();
        try {
            $barang = Barang::findOrFail($request->barang_id);
            if ($barang->stok < $request->jumlah_keluar) {
                return back()->withErrors(['error' => 'Stok barang tidak mencukupi.']);
            }
            $barang->stok -= $request->jumlah_keluar;
            $barang->save();

            TransaksiKeluar::create($request->all());
            DB::commit();
            return redirect()->route('transaksi-keluar.index')->with('success', 'Transaksi keluar berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan transaksi.']);
        }
    }
}
