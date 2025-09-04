@extends('layouts.app')
@section('title', 'Transaksi Barang Keluar')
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
        .form-group.form-group-span-2 {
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
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            opacity: 0;
            transform: translateX(100%);
            animation: slideIn 0.3s forwards;
        }
        .toast-success {
            background-color: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #C8E6C9;
        }
        .toast-error {
            background-color: #FFEBEE;
            color: #C62828;
            border: 1px solid #FFCDD2;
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
            color: white;
            border-radius: 50%;
            margin-right: 15px;
        }
        .toast-icon.success {
            background-color: #2E7D32;
        }
        .toast-icon.error {
            background-color: #C62828;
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
        .error-alert {
            background-color: #FFEBEE;
            color: #C62828;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #FFCDD2;
        }
        .error-alert ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        .error-alert li {
            margin-bottom: 5px;
        }
        .error-alert li:before {
            content: "⚠️ ";
            margin-right: 8px;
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

    {{-- Success Toast --}}
    @if (session('success'))
        <div id="success-toast" class="toast-notification toast-success">
            <div class="toast-icon success">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
            </div>
            <div class="toast-message">{{ session('success') }}</div>
            <button type="button" class="toast-close-btn" onclick="closeToast('success-toast')">&times;</button>
        </div>
    @endif

    {{-- Error Toast --}}
    @if ($errors->has('error'))
        <div id="error-toast" class="toast-notification toast-error">
            <div class="toast-icon error">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM8.5 5a1.5 1.5 0 0 1 3 0v3.5a1.5 1.5 0 0 1-3 0V5ZM12 15.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/>
                </svg>
            </div>
            <div class="toast-message">{{ $errors->first('error') }}</div>
            <button type="button" class="toast-close-btn" onclick="closeToast('error-toast')">&times;</button>
        </div>
    @endif

    <div class="page-header">
        <div class="page-title">Transaksi Barang Keluar</div>
        <div class="page-subtitle">Catat barang yang keluar dari inventori</div>
    </div>

    <h3 class="section-title">Input Transaksi Keluar</h3>
    <div class="form-container">
        {{-- Error Alert dalam Form --}}
        @if ($errors->any())
            <div class="error-alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transaksi-keluar.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" id="tanggal_keluar" class="form-input" value="{{ old('tanggal_keluar') }}" required>
                </div>
                <div class="form-group">
                    <label for="no_transaksi" class="form-label">No Transaksi</label>
                    <input type="text" name="no_transaksi" id="no_transaksi" class="form-input" value="{{ old('no_transaksi') }}" required>
                </div>
                <div class="form-group">
                    <label for="tujuan" class="form-label">Tujuan/Pembeli</label>
                    <input type="text" name="tujuan" id="tujuan" class="form-input" value="{{ old('tujuan') }}" required>
                </div>
                <div class="form-group">
                    <label for="barang_id" class="form-label">Kode barang</label>
                    <select name="barang_id" id="barang_id" class="form-input" required>
                        <option value="">Pilih barang</option>
                        @if(isset($barangs))
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label for="jumlah_keluar" class="form-label">Jumlah Keluar</label>
                    <input type="number" name="jumlah_keluar" id="jumlah_keluar" class="form-input" min="1" value="{{ old('jumlah_keluar') }}" required>
                    <small id="stok-info" style="color: #666; font-size: 12px; margin-top: 5px;"></small>
                </div>
                <div class="form-group form-group-span-2">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" class="form-textarea">{{ old('keterangan') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="harga_jual_satuan" class="form-label">Harga Jual Satuan</label>
                    <input type="number" name="harga_jual_satuan" id="harga_jual_satuan" class="form-input" step="0.01" min="0" value="{{ old('harga_jual_satuan') }}" required>
                </div>
            </div>
            <button type="submit" class="btn-simpan">Simpan Transaksi</button>
        </form>
    </div>

    <h3 class="section-title">Riwayat Barang Keluar</h3>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah (Qty)</th>
                    <th>No Transaksi</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah Harga</th>
                    <th>Tujuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksiKeluars as $transaksi)
                    <tr>
                        <td>{{ $transaksi->tanggal_keluar }}</td>
                        <td>{{ $transaksi->barang->nama_barang }}</td>
                        <td>{{ $transaksi->jumlah_keluar }}</td>
                        <td>{{ $transaksi->no_transaksi }}</td>
                        <td>Rp {{ number_format($transaksi->harga_jual_satuan, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($transaksi->jumlah_keluar * $transaksi->harga_jual_satuan, 0, ',', '.') }}</td>
                        <td>{{ $transaksi->tujuan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px;">Tidak ada data transaksi keluar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const barangData = @json($barangs);

        function closeToast(toastId) {
            const toast = document.getElementById(toastId);
            if (toast) {
                toast.style.animation = 'slideOut 0.3s forwards';
                setTimeout(() => toast.remove(), 300);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Auto hide toasts after 5 seconds
            const toasts = ['success-toast', 'error-toast'];
            toasts.forEach(toastId => {
                const toast = document.getElementById(toastId);
                if (toast) {
                    setTimeout(() => closeToast(toastId), 5000);
                }
            });

            // Add slideOut animation
            const styleSheet = document.createElement('style');
            styleSheet.innerText = `
                @keyframes slideOut {
                    from { opacity: 1; transform: translateX(0); }
                    to { opacity: 0; transform: translateX(100%); }
                }
            `;
            document.head.appendChild(styleSheet);

            // Format currency input
            document.getElementById('harga_jual_satuan').addEventListener('input', function(e) {
                let value = e.target.value;
                value = value.replace(/[^0-9.]/g, '');
                e.target.value = value;
            });

            // Show stock info when barang is selected
            document.getElementById('barang_id').addEventListener('change', function() {
                const selectedId = this.value;
                const stokInfo = document.getElementById('stok-info');
                const jumlahKeluarInput = document.getElementById('jumlah_keluar');
                
                if (selectedId) {
                    const selectedBarang = barangData.find(b => b.id == selectedId);
                    if (selectedBarang) {
                        stokInfo.textContent = `Stok tersedia: ${selectedBarang.stok}`;
                        jumlahKeluarInput.max = selectedBarang.stok;
                        
                        // Validate quantity input
                        jumlahKeluarInput.addEventListener('input', function() {
                            const inputValue = parseInt(this.value);
                            if (inputValue > selectedBarang.stok) {
                                this.setCustomValidity(`Jumlah tidak boleh melebihi stok (${selectedBarang.stok})`);
                                stokInfo.textContent = `⚠️ Jumlah melebihi stok! Stok tersedia: ${selectedBarang.stok}`;
                                stokInfo.style.color = '#C62828';
                            } else {
                                this.setCustomValidity('');
                                stokInfo.textContent = `Stok tersedia: ${selectedBarang.stok}`;
                                stokInfo.style.color = '#666';
                            }
                        });
                    }
                } else {
                    stokInfo.textContent = '';
                    jumlahKeluarInput.removeAttribute('max');
                }
            });

            // Calculate total on quantity and price change
            function calculateTotal() {
                const quantity = document.getElementById('jumlah_keluar').value || 0;
                const price = document.getElementById('harga_jual_satuan').value || 0;
                const total = quantity * price;
                console.log('Total:', total);
            }

            document.getElementById('jumlah_keluar').addEventListener('input', calculateTotal);
            document.getElementById('harga_jual_satuan').addEventListener('input', calculateTotal);
        });
    </script>
@endsection