@extends('layouts.app')

@section('title', 'Pengelolaan Pengguna')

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

        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .form-container {
            background-color: #DCC6A7;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table thead {
            background: #5D4037;
            color: white;
        }
        .data-table th, .data-table td {
            padding: 15px;
            text-align: left;
            font-size: 14px;
            border-bottom: 1px solid #C4A987;
        }
        .data-table tbody tr:last-child td {
            border-bottom: none;
        }
        .data-table tbody tr {
            background-color: #FDFBF7;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .btn-aksi {
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-edit {
            background: #D2B48C;
            color: #5D4037;
        }
        .btn-edit:hover { background: #C19A6B; }
        .btn-hapus { background: #DC143C; }
        .btn-hapus:hover { background: #B22222; }
        .btn-aktifkan { background: #28a745; }
        .btn-aktifkan:hover { background: #218838; }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            color: white;
        }
        .status-aktif { background-color: #28a745; }
        .status-nonaktif { background-color: #DC143C; }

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
            border: 2px solid #C4A987;
            border-radius: 8px;
            font-size: 14px;
            background: white;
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
            background: #AEA495;
            color: #4F330C;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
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
            <button type="button" class="toast-close-btn" onclick="this.parentElement.style.animation='slideOut 0.3s forwards';setTimeout(() => this.parentElement.remove(), 300);">&times;</button>
        </div>
    @endif

    <div class="page-header">
        <div class="page-title">Pengelolaan Pengguna</div>
        <div class="page-subtitle">Kelola akses pengguna sistem</div>
    </div>

    <h3 class="section-title">Daftar Pengguna</h3>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pengelola</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Terakhir Login</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if ($user->status)
                                <span class="status-badge status-aktif">Aktif</span>
                            @else
                                <span class="status-badge status-nonaktif">Nonaktif</span>
                            @endif
                        </td>
                        <td>{{ $user->last_login ? $user->last_login->format('Y-m-d H:i') : 'Belum pernah login' }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn-aksi btn-edit">Edit</a>
                                @if (strtolower($user->name) !== 'admin')
                                    <form id="toggle-form-{{ $user->id }}" action="{{ route('users.toggle-status', $user->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @if($user->status)
                                            <button type="button" class="btn-aksi btn-hapus" onclick="confirmToggleStatus({{ $user->id }}, '{{ $user->name }}', 'nonaktifkan')">Hapus</button>
                                        @else
                                            <button type="button" class="btn-aksi btn-aktifkan" onclick="confirmToggleStatus({{ $user->id }}, '{{ $user->name }}', 'aktifkan')">Aktifkan</button>
                                        @endif
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">Tidak ada data pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h3 class="section-title">Tambah Pengguna Baru</h3>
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
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="name" class="form-label">Nama Pengelola</label>
                    <input type="text" name="name" id="name" class="form-input" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" class="form-input" required>
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">👁️</button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-input" required>
                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-input" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" required>
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation')">👁️</button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="view_report" class="form-label">Akses Laporan</label>
                    <div style="padding: 12px;">
                        <input type="checkbox" name="view_report" id="view_report" value="1" {{ old('view_report') ? 'checked' : '' }} style="transform: scale(1.5);">
                        <label for="view_report"> Izinkan melihat laporan</label>
                    </div>
                </div>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn-simpan">Simpan</button>
                <button type="reset" class="btn-batal">Batal</button>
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

        function confirmToggleStatus(userId, userName, action) {
            const actionText = action === 'aktifkan' ? 'mengaktifkan' : 'menonaktifkan';
            const actionColor = action === 'aktifkan' ? '#28a745' : '#dc3545';
            
            Swal.fire({
                title: 'Konfirmasi',
                text: `Apakah Anda yakin ingin ${actionText} pengguna "${userName}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: actionColor,
                cancelButtonColor: '#6c757d',
                confirmButtonText: `Ya, ${action.charAt(0).toUpperCase() + action.slice(1)}!`,
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'swal-popup',
                    title: 'swal-title',
                    content: 'swal-content'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form untuk toggle status
                    const form = document.getElementById(`toggle-form-${userId}`);
                    form.submit();
                }
            });
        }

        // Toast notification handling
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

            // Show success alert if there's a success message
            @if(session('success'))
                Swal.fire({
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true
                });
            @endif
        });

        // Custom SweetAlert styling
        const style = document.createElement('style');
        style.textContent = `
            .swal-popup {
                font-family: inherit;
            }
            .swal-title {
                color: #333;
                font-weight: 600;
            }
            .swal-content {
                color: #666;
            }
        `;
        document.head.appendChild(style);
    </script>
@endsection