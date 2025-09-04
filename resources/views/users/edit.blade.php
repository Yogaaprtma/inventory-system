@extends('layouts.app')

@section('title', 'Edit Pengguna')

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
            grid-template-columns: repeat(2, 1fr); 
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
            border: 2px solid #C4A987;
            border-radius: 8px;
            font-size: 14px;
            background: white;
        }
        .form-input:focus {
            outline: none;
            border-color: #6B4423;
        }
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrapper .form-input {
            width: 100%;
            padding-right: 40px;
        }
        .password-toggle {
            position: absolute;
            right: 1px;
            top: 1px;
            bottom: 1px;
            width: 40px;
            background: transparent;
            border: none;
            cursor: pointer;
            color: #888;
        }
        .form-buttons {
            display: flex;
            gap: 15px;
        }
        .btn-simpan {
            background: #5D4037;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-batal {
            background: #999;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-header">
        <div class="page-title">Edit Pengguna</div>
        <div class="page-subtitle">Ubah detail untuk pengguna: {{ $user->name }}</div>
    </div>

    <h3 class="form-title">Form Edit Pengguna</h3>
    <div class="form-container">
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="list-style-position: inside; padding-left: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label for="name" class="form-label">Nama Pengelola</label>
                    <input type="text" name="name" id="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Password Baru</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" class="form-input" placeholder="Kosongkan jika tidak diubah">
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">👁️</button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input">
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation')">👁️</button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-input" required>
                        <option value="1" {{ old('status', $user->status) == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status', $user->status) == 0 ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="view_report" class="form-label">Akses Laporan</label>
                    <div style="padding: 12px;">
                        <input type="checkbox" name="view_report" id="view_report" value="1" {{ $user->hasPermissionTo('view-report') ? 'checked' : '' }} style="transform: scale(1.5);">
                        <label for="view_report" style="margin-left: 8px;">Izinkan melihat laporan</label>
                    </div>
                </div>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                <a href="{{ route('users.index') }}" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>

    <script>
        function togglePasswordVisibility(id) {
            const input = document.getElementById(id);
            const button = input.nextElementSibling;
            if (input.type === "password") {
                input.type = "text";
                button.textContent = '🙈';
            } else {
                input.type = "password";
                button.textContent = '👁️';
            }
        }
    </script>
@endsection