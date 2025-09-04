@extends('layouts.app')

@section('title', 'Laporan Inventori')

@section('content')
    <style>
        .page-header {
            background: linear-gradient(135deg, #6B4423 0%, #5D4037 100%);
            color: white;
            padding: 25px 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        .page-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .page-subtitle {
            font-size: 16px;
            opacity: 0.9;
        }
        .section-title {
            font-size: 20px;
            font-weight: bold;
            color: #3E2723;
            margin-bottom: 20px;
        }
        .form-container {
            background-color: #BBB5AC;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-label {
            color: #5D4037;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .form-input {
            padding: 12px 15px;
            border: 2px solid #E0E0E0;
            border-radius: 8px;
            font-size: 14px;
            background: white;
        }
        .form-input:focus {
            outline: none;
            border-color: #6B4423;
            box-shadow: 0 0 0 3px rgba(107, 68, 35, 0.1);
        }
        .form-buttons {
            display: flex;
            gap: 15px;
            margin-top: 10px;
            flex-wrap: wrap;
        }
        .btn-laporan {
            background: #5D4037;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
        }
        .btn-laporan:hover {
            background: #3E2723;
            transform: translateY(-2px);
        }
        .btn-laporan.export {
            background-color: #1E6E42;
        }
        .btn-laporan.export:hover {
            background-color: #144e2e;
        }
        .btn-laporan.print {
            background-color: #6c757d;
        }
        .btn-laporan.print:hover {
            background-color: #5a6268;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #5D4037;
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 30px;
            margin-bottom: 30px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table thead {
            background: linear-gradient(135deg, #6B4423 0%, #5D4037 100%);
            color: white;
        }
        .data-table th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        .data-table tbody tr {
            border-bottom: 1px solid #E0E0E0;
        }
        .data-table td {
            padding: 15px 20px;
            color: #333;
            font-size: 14px;
        }
        .status-menipis {
            color: #DC143C;
            font-weight: bold;
        }
        .status-aman {
            color: #2E7D32;
        }

        .report-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>

    <div class="page-header">
        <div class="page-title">LAPORAN</div>
        <div class="page-subtitle">Laporan dan analisis inventori</div>
    </div>

    <h3 class="section-title">Filter Laporan</h3>
    <div class="form-container">
        <form action="{{ route('laporan.filter') }}" method="POST" id="filterForm">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="jenis_laporan" class="form-label">Jenis Laporan</label>
                    <select name="jenis_laporan" id="jenis_laporan" class="form-input" required>
                        <option value="stok" {{ (old('jenis_laporan') ?? $jenisLaporan ?? '') == 'stok' ? 'selected' : '' }}>Laporan Stok Barang</option>
                        <option value="penjualan" {{ (old('jenis_laporan') ?? $jenisLaporan ?? '') == 'penjualan' ? 'selected' : '' }}>Laporan Penjualan</option>
                        <option value="pembelian" {{ (old('jenis_laporan') ?? $jenisLaporan ?? '') == 'pembelian' ? 'selected' : '' }}>Laporan Pembelian</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="periode" class="form-label">Periode</label>
                    <input type="text" name="periode" id="periode" class="form-input" placeholder="Contoh: Agustus 2025" value="{{ old('periode') ?? $periode ?? '' }}">
                </div>
                <div class="form-group">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-input" required value="{{ old('tanggal_mulai') ?? $tanggalMulai ?? '' }}">
                </div>
                <div class="form-group">
                    <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-input" required value="{{ old('tanggal_akhir') ?? $tanggalAkhir ?? '' }}">
                </div>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn-laporan">Tampilkan Laporan</button>
                <button type="button" class="btn-laporan export" onclick="exportLaporan()">Export Excel</button>
                <button type="button" class="btn-laporan print" onclick="printLaporan()">Print</button>
            </div>
        </form>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number">Rp {{ number_format($statistics['totalPenjualan'] ?? 0, 0, ',', '.') }}</span>
            <span class="stat-label">Total Penjualan (Bulan ini)</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">Rp {{ number_format($statistics['totalPembelian'] ?? 0, 0, ',', '.') }}</span>
            <span class="stat-label">Total Pembelian (Bulan ini)</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">Rp {{ number_format($statistics['labaKotor'] ?? 0, 0, ',', '.') }}</span>
            <span class="stat-label">Laba Kotor (Bulan ini)</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ number_format($statistics['persenStokMenipis'] ?? 0, 1, ',', '.') }}%</span>
            <span class="stat-label">Stok Menipis</span>
        </div>
    </div>

    @if(isset($filterApplied) && $filterApplied)
    <div class="table-container">
        <h3 class="section-title">
            Hasil Laporan {{ ucfirst($jenisLaporan) }} 
            @if(isset($periode))
                - {{ $periode }}
            @endif
        </h3>
        
        @if($laporanData->count() > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        @if($jenisLaporan == 'stok')
                            <th>Kode Barang</th>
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
                    @foreach($laporanData as $item)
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
                                <td>Rp {{ number_format($item['harga_beli'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['harga_jual'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['nilai_stok'], 0, ',', '.') }}</td>
                            @elseif($jenisLaporan == 'penjualan')
                                <td>{{ $item['no_transaksi'] }}</td>
                                <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>
                                <td>{{ $item['barang'] }}</td>
                                <td>{{ $item['tujuan'] }}</td>
                                <td>{{ $item['jumlah'] }}</td>
                                <td>Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['total'], 0, ',', '.') }}</td>
                                <td>{{ $item['keterangan'] ?? '-' }}</td>
                            @elseif($jenisLaporan == 'pembelian')
                                <td>{{ $item['no_transaksi'] }}</td>
                                <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>
                                <td>{{ $item['barang'] }}</td>
                                <td>{{ $item['supplier'] }}</td>
                                <td>{{ $item['jumlah'] }}</td>
                                <td>Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['total'], 0, ',', '.') }}</td>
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
    </div>
    @endif

    <div class="table-container">
        <h3 class="section-title">Laporan Cepat</h3>
        <div class="report-actions">
            <button type="button" class="btn-laporan" onclick="quickReport('stok')">Laporan Stok Saat Ini</button>
            <button type="button" class="btn-laporan" onclick="quickReport('penjualan')">Laporan Penjualan Hari Ini</button>
            <button type="button" class="btn-laporan" onclick="quickReport('pembelian')">Laporan Pembelian Hari Ini</button>
        </div>
    </div>

    <script>
        function exportLaporan() {
            const form = document.getElementById('filterForm');
            const formData = new FormData(form);
            
            // Validate form
            if (!formData.get('tanggal_mulai') || !formData.get('tanggal_akhir')) {
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Silakan isi tanggal mulai dan tanggal akhir terlebih dahulu.',
                    icon: 'warning',
                    confirmButtonColor: '#f39c12'
                });
                return;
            }
            
            const params = new URLSearchParams(formData);
            window.location.href = '{{ route("laporan.export") }}?' + params.toString();
        }

        function printLaporan() {
            const form = document.getElementById('filterForm');
            const formData = new FormData(form);
            
            // Validate form
            if (!formData.get('tanggal_mulai') || !formData.get('tanggal_akhir')) {
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Silakan isi tanggal mulai dan tanggal akhir terlebih dahulu.',
                    icon: 'warning',
                    confirmButtonColor: '#f39c12'
                });
                return;
            }
            
            const params = new URLSearchParams(formData);
            window.open('{{ route("laporan.print") }}?' + params.toString(), '_blank');
        }

        function quickReport(jenis) {
            const today = new Date().toISOString().split('T')[0];
            
            // Set form values
            document.getElementById('jenis_laporan').value = jenis;
            document.getElementById('tanggal_mulai').value = today;
            document.getElementById('tanggal_akhir').value = today;
            
            if (jenis === 'stok') {
                // For stock report, use broader date range (current month)
                const startOfMonth = new Date();
                startOfMonth.setDate(1);
                document.getElementById('tanggal_mulai').value = startOfMonth.toISOString().split('T')[0];
                document.getElementById('tanggal_akhir').value = today;
            }
            
            // Submit form
            document.getElementById('filterForm').submit();
        }

        // Set default dates to current month
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            
            if (!document.getElementById('tanggal_mulai').value) {
                document.getElementById('tanggal_mulai').value = startOfMonth.toISOString().split('T')[0];
            }
            if (!document.getElementById('tanggal_akhir').value) {
                document.getElementById('tanggal_akhir').value = today.toISOString().split('T')[0];
            }
        });
    </script>
@endsection