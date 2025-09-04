@extends('layouts.app')

@section('title', 'Manajemen Barang')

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

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 20px;
            font-weight: bold;
            color: #3E2723;
        }

        .btn-tambah {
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

        .btn-tambah:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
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
            transition: background-color 0.2s ease;
        }

        .data-table tbody tr:hover {
            background-color: #F9F9F9;
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table td {
            padding: 15px 20px;
            color: #333;
            font-size: 14px;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-detail {
            background: #4CAF50;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-detail:hover {
            background: #45A049;
        }

        .btn-edit {
            background: #D2B48C;
            color: #5D4037;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-edit:hover {
            background: #C19A6B;
        }

        .btn-hapus {
            background: #DC143C;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-hapus:hover {
            background: #B22222;
        }

        .form-container {
            background-color: #DCC6A7;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            display: none;
            animation: slideDown 0.3s ease;
        }

        .form-container.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-title {
            font-size: 20px;
            font-weight: bold;
            color: #3E2723;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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
            transition: all 0.3s ease;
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

        .btn-batal {
            background: #999;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-batal:hover {
            background: #777;
            transform: translateY(-2px);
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

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s ease;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-title {
            font-size: 20px;
            font-weight: bold;
            color: #3E2723;
        }

        .modal-close {
            background: transparent;
            border: none;
            font-size: 20px;
            color: #999;
            cursor: pointer;
        }

        .modal-close:hover {
            color: #333;
        }

        .modal-body {
            font-size: 14px;
            color: #333;
        }

        .modal-body p {
            margin-bottom: 10px;
        }

        .modal-body strong {
            color: #5D4037;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .data-table th,
            .data-table td {
                padding: 10px 8px;
                font-size: 12px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 5px;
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
        <div class="page-title">Manajemen Barang</div>
        <div class="page-subtitle">Kelola data barang inventori</div>
    </div>

    <div class="section-header">
        <h3 class="section-title">Daftar Barang</h3>
        <button onclick="toggleForm()" class="btn-tambah" id="btnTambah">+ Tambah Barang</button>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $barang)
                    <tr>
                        <td>{{ $barang->kode_barang }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->stok }}</td>
                        <td>Rp. {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                        <td>Rp. {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-detail" onclick="showDetailModal({{ json_encode($barang) }})">Detail</button>
                                <a href="{{ route('barang.edit', $barang->id) }}" class="btn-edit">Edit</a>
                                <form id="delete-form-{{ $barang->id }}" action="{{ route('barang.destroy', $barang->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn-hapus" onclick="confirmDelete({{ $barang->id }})">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                            Tidak ada barang
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="formContainer" class="form-container">
        <h3 class="form-title">Tambah Data Barang</h3>
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="list-style-position: inside;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('barang.store') }}" method="POST" id="formTambah">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="kode_barang" class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang" id="kode_barang" class="form-input" value="{{ old('kode_barang') }}" required>
                </div>
                <div class="form-group">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" class="form-input" value="{{ old('nama_barang') }}" required>
                </div>
                <div class="form-group">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" name="stok" id="stok" class="form-input" value="{{ old('stok') }}" required>
                </div>
                <div class="form-group">
                    <label for="harga_beli" class="form-label">Harga Beli</label>
                    <input type="number" name="harga_beli" id="harga_beli" class="form-input" step="0.01" value="{{ old('harga_beli') }}" required>
                </div>
                <div class="form-group">
                    <label for="harga_jual" class="form-label">Harga Jual</label>
                    <input type="number" name="harga_jual" id="harga_jual" class="form-input" step="0.01" value="{{ old('harga_jual') }}" required>
                </div>
                <div class="form-group">
                    <label for="minimum_stok" class="form-label">Minimum Stok</label>
                    <input type="number" name="minimum_stok" id="minimum_stok" class="form-input" value="{{ old('minimum_stok') }}" required>
                </div>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn-simpan">Simpan</button>
                <button type="button" onclick="hideForm()" class="btn-batal">Batal</button>
            </div>
        </form>
    </div>

    <div id="detailModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Detail Barang</h3>
                <button class="modal-close" onclick="closeDetailModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p><strong>Kode Barang:</strong> <span id="modal-kode-barang"></span></p>
                <p><strong>Nama Barang:</strong> <span id="modal-nama-barang"></span></p>
                <p><strong>Stok:</strong> <span id="modal-stok"></span></p>
                <p><strong>Harga Beli:</strong> <span id="modal-harga-beli"></span></p>
                <p><strong>Harga Jual:</strong> <span id="modal-harga-jual"></span></p>
                <p><strong>Minimum Stok:</strong> <span id="modal-minimum-stok"></span></p>
            </div>
        </div>
    </div>

    <script>
        function toggleForm() {
            const formContainer = document.getElementById('formContainer');
            const btnTambah = document.getElementById('btnTambah');
            if (formContainer.classList.contains('show')) {
                hideForm();
            } else {
                showForm();
            }
        }

        function showForm() {
            const formContainer = document.getElementById('formContainer');
            const btnTambah = document.getElementById('btnTambah');
            formContainer.classList.add('show');
            btnTambah.textContent = '- Tutup Form';
            setTimeout(() => formContainer.scrollIntoView({ behavior: 'smooth', block: 'start' }), 100);
        }

        function hideForm() {
            const formContainer = document.getElementById('formContainer');
            const btnTambah = document.getElementById('btnTambah');
            formContainer.classList.remove('show');
            btnTambah.textContent = '+ Tambah Barang';
            document.getElementById('formTambah').reset();
        }

        function confirmDelete(barangId) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data barang ini akan dihapus secara permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC143C',
                cancelButtonColor: '#999',
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${barangId}`).submit();
                }
            });
        }

        function showDetailModal(barang) {
            const modal = document.getElementById('detailModal');
            document.getElementById('modal-kode-barang').textContent = barang.kode_barang;
            document.getElementById('modal-nama-barang').textContent = barang.nama_barang;
            document.getElementById('modal-stok').textContent = barang.stok;
            document.getElementById('modal-harga-beli').textContent = 'Rp. ' + Number(barang.harga_beli).toLocaleString('id-ID');
            document.getElementById('modal-harga-jual').textContent = 'Rp. ' + Number(barang.harga_jual).toLocaleString('id-ID');
            document.getElementById('modal-minimum-stok').textContent = barang.minimum_stok;
            modal.classList.add('show');
        }

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            modal.classList.remove('show');
        }

        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                hideForm();
            @endif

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
        });
    </script>
@endsection