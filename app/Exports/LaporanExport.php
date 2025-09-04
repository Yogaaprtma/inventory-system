<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromCollection, WithHeadings, WithTitle, WithStyles
{
    protected $data;
    protected $statistics;
    protected $jenisLaporan;

    public function __construct($data, $statistics, $jenisLaporan)
    {
        $this->data = $data;
        $this->statistics = $statistics;
        $this->jenisLaporan = $jenisLaporan;
    }

    public function collection()
    {
        return collect($this->data);
    }

    public function headings(): array
    {
        switch ($this->jenisLaporan) {
            case 'penjualan':
                return [
                    'No Transaksi',
                    'Tanggal',
                    'Nama Barang',
                    'Tujuan',
                    'Jumlah',
                    'Harga Satuan',
                    'Total',
                    'Keterangan'
                ];

            case 'pembelian':
                return [
                    'No Transaksi',
                    'Tanggal',
                    'Nama Barang',
                    'Supplier',
                    'Jumlah',
                    'Harga Satuan',
                    'Total',
                    'Keterangan'
                ];

            case 'stok':
            default:
                return [
                    'Kode Barang',
                    'Nama Barang',
                    'Stok',
                    'Minimum Stok',
                    'Status',
                    'Harga Beli',
                    'Harga Jual',
                    'Nilai Stok'
                ];
        }
    }

    public function title(): string
    {
        return ucfirst($this->jenisLaporan) . ' Report';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}