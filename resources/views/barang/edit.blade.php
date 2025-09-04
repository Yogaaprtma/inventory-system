@extends('layouts.app')

@section('title', 'Edit Barang')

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

        .form-container {
            background-color: #DCC6A7;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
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
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-batal:hover {
            background: #777;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-header">
        <div class="page-title">Edit Barang</div>
        <div class="page-subtitle">Ubah detail data untuk barang: {{ $barang->nama_barang }}</div>
    </div>

    <h3 class="form-title">Form Edit Barang</h3>
    <div class="form-container">
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="list-style-position: inside;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('barang.update', $barang->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label for="kode_barang" class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang" id="kode_barang" class="form-input" value="{{ old('kode_barang', $barang->kode_barang) }}" required>
                </div>
                <div class="form-group">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" class="form-input" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                </div>
                <div class="form-group">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" name="stok" id="stok" class="form-input" value="{{ old('stok', $barang->stok) }}" required>
                </div>
                <div class="form-group">
                    <label for="harga_beli" class="form-label">Harga Beli</label>
                    <input type="number" name="harga_beli" id="harga_beli" class="form-input" step="0.01" value="{{ old('harga_beli', $barang->harga_beli) }}" required>
                </div>
                <div class="form-group">
                    <label for="harga_jual" class="form-label">Harga Jual</label>
                    <input type="number" name="harga_jual" id="harga_jual" class="form-input" step="0.01" value="{{ old('harga_jual', $barang->harga_jual) }}" required>
                </div>
                <div class="form-group">
                    <label for="minimum_stok" class="form-label">Minimum Stok</label>
                    <input type="number" name="minimum_stok" id="minimum_stok" class="form-input" value="{{ old('minimum_stok', $barang->minimum_stok) }}" required>
                </div>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                <a href="{{ route('barang.index') }}" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>
@endsection