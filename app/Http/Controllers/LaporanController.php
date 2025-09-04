<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Barang;
use Illuminate\Http\Request;
use App\Exports\LaporanExport;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index()
    {
        // Hitung statistik default (bulan ini)
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $statistics = $this->calculateStatistics($startOfMonth, $endOfMonth);

        // Data barang untuk tabel stok
        $barangs = Barang::all();

        return view('laporan.index', compact('statistics', 'barangs'));
    }

    public function filter(Request $request)
    {
        $request->validate([
            'jenis_laporan' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $startDate = Carbon::parse($request->tanggal_mulai);
        $endDate = Carbon::parse($request->tanggal_akhir);
        
        // Hitung statistik berdasarkan filter
        $statistics = $this->calculateStatistics($startDate, $endDate);
        
        // Data untuk laporan berdasarkan jenis
        $laporanData = $this->getLaporanData($request->jenis_laporan, $startDate, $endDate);
        
        return view('laporan.index', [
            'statistics' => $statistics,
            'barangs' => Barang::all(),
            'laporanData' => $laporanData,
            'filterApplied' => true,
            'jenisLaporan' => $request->jenis_laporan,
            'tanggalMulai' => $request->tanggal_mulai,
            'tanggalAkhir' => $request->tanggal_akhir,
            'periode' => $request->periode ?? $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y')
        ]);
    }

    public function export(Request $request)
    {
        $jenisLaporan = $request->get('jenis_laporan', 'stok');
        $startDate = $request->get('tanggal_mulai') ? Carbon::parse($request->get('tanggal_mulai')) : Carbon::now()->startOfMonth();
        $endDate = $request->get('tanggal_akhir') ? Carbon::parse($request->get('tanggal_akhir')) : Carbon::now()->endOfMonth();
        
        $data = $this->getLaporanData($jenisLaporan, $startDate, $endDate);
        $statistics = $this->calculateStatistics($startDate, $endDate);
        
        $fileName = 'laporan_' . $jenisLaporan . '_' . $startDate->format('Y-m-d') . '_' . $endDate->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new LaporanExport($data, $statistics, $jenisLaporan), $fileName);
    }

    public function print(Request $request)
    {
        $jenisLaporan = $request->get('jenis_laporan', 'stok');
        $startDate = $request->get('tanggal_mulai') ? Carbon::parse($request->get('tanggal_mulai')) : Carbon::now()->startOfMonth();
        $endDate = $request->get('tanggal_akhir') ? Carbon::parse($request->get('tanggal_akhir')) : Carbon::now()->endOfMonth();
        
        $data = $this->getLaporanData($jenisLaporan, $startDate, $endDate);
        $statistics = $this->calculateStatistics($startDate, $endDate);
        
        return view('laporan.print', [
            'data' => $data,
            'statistics' => $statistics,
            'jenisLaporan' => $jenisLaporan,
            'periode' => $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y'),
            'tanggalCetak' => Carbon::now()->format('d/m/Y H:i:s')
        ]);
    }

    private function calculateStatistics($startDate, $endDate)
    {
        // Total Penjualan (TransaksiKeluar)
        $totalPenjualan = TransaksiKeluar::whereBetween('tanggal_keluar', [$startDate, $endDate])
            ->join('barangs', 'transaksi_keluars.barang_id', '=', 'barangs.id')
            ->sum(\DB::raw('jumlah_keluar * harga_jual_satuan'));

        // Total Pembelian (TransaksiMasuk)
        $totalPembelian = TransaksiMasuk::whereBetween('tanggal_masuk', [$startDate, $endDate])
            ->join('barangs', 'transaksi_masuks.barang_id', '=', 'barangs.id')
            ->sum(\DB::raw('jumlah_masuk * harga_beli_satuan'));

        // Laba Kotor
        $labaKotor = $totalPenjualan - $totalPembelian;

        // Persentase Stok Menipis
        $totalBarang = Barang::count();
        $barangMenipis = Barang::whereRaw('stok <= minimum_stok')->count();
        $persenStokMenipis = $totalBarang > 0 ? ($barangMenipis / $totalBarang) * 100 : 0;

        return [
            'totalPenjualan' => $totalPenjualan,
            'totalPembelian' => $totalPembelian,
            'labaKotor' => $labaKotor,
            'persenStokMenipis' => $persenStokMenipis,
            'totalBarang' => $totalBarang,
            'barangMenipis' => $barangMenipis
        ];
    }

    private function getLaporanData($jenisLaporan, $startDate, $endDate)
    {
        switch ($jenisLaporan) {
            case 'penjualan':
                return TransaksiKeluar::with('barang')
                    ->whereBetween('tanggal_keluar', [$startDate, $endDate])
                    ->get()
                    ->map(function ($transaksi) {
                        return [
                            'no_transaksi' => $transaksi->no_transaksi,
                            'tanggal' => $transaksi->tanggal_keluar,
                            'barang' => $transaksi->barang->nama_barang,
                            'tujuan' => $transaksi->tujuan,
                            'jumlah' => $transaksi->jumlah_keluar,
                            'harga_satuan' => $transaksi->harga_jual_satuan,
                            'total' => $transaksi->jumlah_keluar * $transaksi->harga_jual_satuan,
                            'keterangan' => $transaksi->keterangan
                        ];
                    });

            case 'pembelian':
                return TransaksiMasuk::with('barang')
                    ->whereBetween('tanggal_masuk', [$startDate, $endDate])
                    ->get()
                    ->map(function ($transaksi) {
                        return [
                            'no_transaksi' => $transaksi->no_transaksi,
                            'tanggal' => $transaksi->tanggal_masuk,
                            'barang' => $transaksi->barang->nama_barang,
                            'supplier' => $transaksi->supplier,
                            'jumlah' => $transaksi->jumlah_masuk,
                            'harga_satuan' => $transaksi->harga_beli_satuan,
                            'total' => $transaksi->jumlah_masuk * $transaksi->harga_beli_satuan,
                            'keterangan' => $transaksi->keterangan
                        ];
                    });

            case 'stok':
            default:
                return Barang::all()->map(function ($barang) {
                    return [
                        'kode_barang' => $barang->kode_barang,
                        'nama_barang' => $barang->nama_barang,
                        'stok' => $barang->stok,
                        'minimum_stok' => $barang->minimum_stok,
                        'status' => $barang->stok <= $barang->minimum_stok ? 'Menipis' : 'Aman',
                        'harga_beli' => $barang->harga_beli,
                        'harga_jual' => $barang->harga_jual,
                        'nilai_stok' => $barang->stok * $barang->harga_beli
                    ];
                });
        }
    }
}
