@extends('layouts.app')

@section('title', 'Transaksi Barang Masuk')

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
            background-color: #DCC6A7;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-group-span-2 {
            grid-row: span 2;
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
            transition: all 0.3s ease;
            background: white;
        }

        .form-input:focus {
            outline: none;
            border-color: #6B4423;
            box-shadow: 0 0 0 3px rgba(107, 68, 35, 0.1);
        }

        .form-textarea {
            padding: 12px 15px;
            border: 2px solid #E0E0E0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
            min-height: 120px;
            resize: vertical;
            height: 100%; 
        }

        .form-textarea:focus {
            outline: none;
            border-color: #6B4423;
            box-shadow: 0 0 0 3px rgba(107, 68, 35, 0.1);
        }

        .btn-simpan {
            background: linear-gradient(135deg, #6B4423 0%, #5D4037 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-simpan:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .table-container {
            background: rgba(181, 172, 164, 0.3);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .data-table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
            border-collapse: collapse;
        }

        .data-table thead {
            background: linear-gradient(135deg, #6B4423 0%, #5D4037 100%);
            color: white;
        }

        .data-table th {
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            border: none;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #E0E0E0;
            transition: background-color 0.2s ease;
        }

        .data-table tbody tr:hover {
            background-color: #F9F9F9;
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table td {
            padding: 12px;
            color: #333;
            font-size: 13px;
            border: none;
        }

        .toast-notification {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 1000;
            display: flex;
            align-items: center;
            max-width: 350px;
            padding: 15px;
            background-color: #E8F5E9;
            color: #2E7D32;
            border-radius: 12px;
            border: 1px solid #C8E6C9;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            opacity: 0;
            transform: translateX(100%);
            animation: slideIn 0.3s forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .toast-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background-color: #2E7D32;
            color: white;
            border-radius: 50%;
            margin-right: 15px;
        }

        .toast-icon svg {
            width: 20px;
            height: 20px;
        }

        .toast-message {
            font-size: 14px;
            font-weight: 500;
        }

        .toast-close-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: transparent;
            border: none;
            color: #999;
            cursor: pointer;
            font-size: 16px;
        }

        .toast-close-btn:hover {
            color: #333;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .data-table {
                font-size: 11px;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px 6px;
            }
            
            .page-header {
                padding: 20px 25px;
            }
            
            .page-title {
                font-size: 24px;
            }
            
            .form-container,
            .table-container {
                padding: 20px;
            }

            .form-group.form-group-span-2 {
                grid-row: auto;
            }
        }

        @media (max-width: 480px) {
            .data-table th,
            .data-table td {
                padding: 6px 4px;
                font-size: 10px;
            }
        }
    </style>

    @if (session('success'))
        <div id="success-toast" class="toast-notification">
            <div class="toast-icon">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
            </div>
            <div class="toast-message">{{ session('success') }}</div>
            <button type="button" class="toast-close-btn" onclick="this.parentElement.style.animation='slideOut 0.3s forwards';setTimeout(() => this.parentElement.remove(), 300);">
                &times;
            </button>
        </div>
    @endif

    <div class="page-header">
        <div class="page-title">Transaksi Barang Masuk</div>
        <div class="page-subtitle">Catat barang yang masuk dari inventori</div>
    </div>

    <h3 class="section-title">Input Barang Masuk</h3>
    <div class="form-container">
        <form action="{{ route('transaksi-masuk.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="no_transaksi" class="form-label">Nomer transaksi</label>
                    <input type="text" name="no_transaksi" id="no_transaksi" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="supplier" class="form-label">Supplier</label>
                    <input type="text" name="supplier" id="supplier" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="barang_id" class="form-label">Kode barang</label>
                    <select name="barang_id" id="barang_id" class="form-input" required>
                        <option value="">Pilih barang</option>
                        @if(isset($barangs))
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}">{{ $barang->kode_barang }} - {{ $barang->nama_barang }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label for="jumlah_masuk" class="form-label">Jumlah Masuk</label>
                    <input type="number" name="jumlah_masuk" id="jumlah_masuk" class="form-input" min="1" required>
                </div>
                <div class="form-group form-group-span-2">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" class="form-textarea"></textarea>
                </div>
                <div class="form-group">
                    <label for="harga_beli_satuan" class="form-label">Harga Beli Satuan</label>
                    <input type="number" name="harga_beli_satuan" id="harga_beli_satuan" class="form-input" step="0.01" min="0" required>
                </div>
            </div>
            <button type="submit" class="btn-simpan">Simpan Transaksi</button>
        </form>
    </div>

    <h3 class="section-title">Riwayat Barang Masuk</h3>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>No. Transaksi</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Supplier</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($transaksiMasuks) && $transaksiMasuks->count() > 0)
                    @foreach ($transaksiMasuks as $transaksi)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($transaksi->tanggal_masuk)->format('d-m-Y') }}</td>
                            <td>{{ $transaksi->barang->nama_barang ?? 'N/A' }}</td>
                            <td>{{ $transaksi->jumlah_masuk }}</td>
                            <td>{{ $transaksi->no_transaksi }}</td>
                            <td>Rp. {{ number_format($transaksi->harga_beli_satuan, 0, ',', '.') }}</td>
                            <td>Rp. {{ number_format($transaksi->jumlah_masuk * $transaksi->harga_beli_satuan, 0, ',', '.') }}</td>
                            <td>{{ $transaksi->supplier }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #666;">
                            Tidak ada barang
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('success-toast');
            if (toast) {
                function hideToast() {
                    toast.style.animation = 'slideOut 0.3s forwards';
                    setTimeout(() => toast.remove(), 300);
                }
                setTimeout(hideToast, 5000);
                const closeButton = toast.querySelector('.toast-close-btn');
                if (closeButton) {
                    closeButton.addEventListener('click', hideToast);
                }

                const styleSheet = document.createElement('style');
                styleSheet.innerText = `
                    @keyframes slideOut {
                        from { opacity: 1; transform: translateX(0); }
                        to { opacity: 0; transform: translateX(100%); }
                    }
                `;
                document.head.appendChild(styleSheet);
            }

            // Format currency input
            document.getElementById('harga_beli_satuan').addEventListener('input', function(e) {
                let value = e.target.value;
                // Remove non-numeric characters except decimal point
                value = value.replace(/[^0-9.]/g, '');
                e.target.value = value;
            });

            // Calculate total on quantity and price change
            function calculateTotal() {
                const quantity = document.getElementById('jumlah_masuk').value || 0;
                const price = document.getElementById('harga_beli_satuan').value || 0;
                const total = quantity * price;
                
                // You can display total if needed
                console.log('Total:', total);
            }

            document.getElementById('jumlah_masuk').addEventListener('input', calculateTotal);
            document.getElementById('harga_beli_satuan').addEventListener('input', calculateTotal);
        });
    </script>
@endsection