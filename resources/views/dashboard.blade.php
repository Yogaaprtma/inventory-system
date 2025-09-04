@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <style>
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
            animation: slideIn 0.5s forwards;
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
    </style>

    @if (session('success'))
        <div id="success-toast" class="toast-notification">
            <div class="toast-icon">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
            </div>
            <div class="toast-message">{{ session('success') }}</div>
            <button type="button" class="toast-close-btn" data-dismiss-target="#success-toast" aria-label="Close">
                &times;
            </button>
        </div>
    @endif

    <div class="dashboard-header">
        <div class="dashboard-title">DASHBOARD</div>
        <div class="dashboard-subtitle">Ringkasan Inventori Toko</div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number">{{ $totalBarang}}</span>
            <div class="stat-label">Total barang</div>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $barangMasukBulanIni}}</span>
            <div class="stat-label">Barang masuk (bulan ini)</div>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $barangKeluarBulanIni}}</span>
            <div class="stat-label">Barang keluar (bulan ini)</div>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $stokMenipis->count()}}</span>
            <div class="stat-label">Stok Menipis</div>
        </div>
    </div>

    <h3 class="table-title">Barang dengan stok menipis</h3>
    <div class="table-section">
        <table class="custom-table">
            <thead class="table-header">
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Stok Tersisa</th>
                    <th>Minimum Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse ($stokMenipis ?? [] as $barang)
                    <tr>
                        <td>{{ $barang->kode_barang }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->stok }}</td>
                        <td>{{ $barang->minimum_stok }}</td>
                        <td>
                            @if($barang->stok <= ($barang->minimum_stok * 0.5))
                                <span class="status-badge status-kritis">Kritis</span>
                            @elseif($barang->stok <= $barang->minimum_stok)
                                <span class="status-badge status-rendah">Rendah</span>
                            @else
                                <span class="status-badge status-aman">Aman</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #666;">
                            Tidak ada barang dengan stok menipis
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('success-toast');
            if (toast) {
                // Sembunyikan notifikasi setelah 5 detik
                setTimeout(() => {
                    toast.style.opacity = '0';
                    // Hapus elemen dari DOM setelah transisi selesai
                    setTimeout(() => toast.remove(), 500);
                }, 5000);

                // Fungsi untuk tombol close
                const closeButton = toast.querySelector('[data-dismiss-target="#success-toast"]');
                if (closeButton) {
                    closeButton.addEventListener('click', function() {
                        toast.style.opacity = '0';
                        setTimeout(() => toast.remove(), 500);
                    });
                }
            }
        });
    </script>
@endsection