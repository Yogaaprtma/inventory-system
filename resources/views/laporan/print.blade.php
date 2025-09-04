<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($jenisLaporan) }} - Laporan Inventori</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: white;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 18px;
            color: #666;
            margin-bottom: 10px;
        }
        .report-info {
            font-size: 14px;
            color: #888;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            border: 1px solid #dee2e6;
        }
        .stat-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        .stat-number {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 8px 12px;
            text-align: left;
            font-weight: bold;
            font-size: 12px;
        }
        .data-table td {
            border: 1px solid #dee2e6;
            padding: 8px 12px;
            font-size: 11px;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .status-menipis {
            color: #dc3545;
            font-weight: bold;
        }
        .status-aman {
            color: #28a745;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 12px;
            color: #666;
        }
        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .data-table {
                font-size: 10px;
            }
            .data-table th,
            .data-table td {
                padding: 6px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">SISTEM INVENTORI</div>
        <div class="report-title">LAPORAN {{ strtoupper($jenisLaporan) }}</div>
        <div class="report-info">
            Periode: {{ $periode }}<br>
            Dicetak pada: {{ $tanggalCetak }}
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Penjualan</div>
            <div class="stat-number">Rp {{ number_format($statistics['totalPenjualan'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Pembelian</div>
            <div class="stat-number">Rp {{ number_format($statistics['totalPembelian'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Laba Kotor</div>
            <div class="stat-number">Rp {{ number_format($statistics['labaKotor'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Stok Menipis</div>
            <div class="stat-number">{{ number_format($statistics['persenStokMenipis'], 1) }}%</div>
        </div>
    </div>

    @if($data->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    @if($jenisLaporan == 'stok')
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Min. Stok</th>
                        <th>Status</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Nilai Stok</th>
                    @elseif($jenisLaporan == 'penjualan')
                        <th>No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Tujuan</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>Keterangan</th>
                    @elseif($jenisLaporan == 'pembelian')
                        <th>No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Supplier</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>Keterangan</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                    <tr>
                        @if($jenisLaporan == 'stok')
                            <td>{{ $item['kode_barang'] }}</td>
                            <td>{{ $item['nama_barang'] }}</td>
                            <td>{{ $item['stok'] }}</td>
                            <td>{{ $item['minimum_stok'] }}</td>
                            <td>
                                <span class="{{ $item['status'] == 'Menipis' ? 'status-menipis' : 'status-aman' }}">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                            <td>{{ number_format($item['harga_beli'], 0, ',', '.') }}</td>
                            <td>{{ number_format($item['harga_jual'], 0, ',', '.') }}</td>
                            <td>{{ number_format($item['nilai_stok'], 0, ',', '.') }}</td>
                        @elseif($jenisLaporan == 'penjualan')
                            <td>{{ $item['no_transaksi'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>
                            <td>{{ $item['barang'] }}</td>
                            <td>{{ $item['tujuan'] }}</td>
                            <td>{{ $item['jumlah'] }}</td>
                            <td>{{ number_format($item['harga_satuan'], 0, ',', '.') }}</td>
                            <td>{{ number_format($item['total'], 0, ',', '.') }}</td>
                            <td>{{ $item['keterangan'] ?? '-' }}</td>
                        @elseif($jenisLaporan == 'pembelian')
                            <td>{{ $item['no_transaksi'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>
                            <td>{{ $item['barang'] }}</td>
                            <td>{{ $item['supplier'] }}</td>
                            <td>{{ $item['jumlah'] }}</td>
                            <td>{{ number_format($item['harga_satuan'], 0, ',', '.') }}</td>
                            <td>{{ number_format($item['total'], 0, ',', '.') }}</td>
                            <td>{{ $item['keterangan'] ?? '-' }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 40px; color: #666;">
            Tidak ada data untuk periode yang dipilih.
        </div>
    @endif

    <div class="footer">
        <div>Total data: {{ $data->count() }} item</div>
        <div>Halaman ini dicetak secara otomatis oleh sistem</div>
    </div>

    <script>
        window.onload = function() {
            setTimeout(() => {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>