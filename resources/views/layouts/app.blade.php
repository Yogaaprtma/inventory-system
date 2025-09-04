<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Inventori - @yield('title')</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #8B5A2B 0%, #A0522D 100%);
            min-height: 100vh;
        }

        .main-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 320px;
            background: linear-gradient(180deg, #8B5A2B 0%, #6B4423 100%);
            padding: 30px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
        }

        .sidebar-header {
            padding: 0 30px 40px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }

        .sidebar-title {
            color: white;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .sidebar-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            text-align: center;
        }

        .sidebar-nav {
            padding: 0 15px;
        }

        .nav-item {
            margin-bottom: 8px;
        }

        .nav-link {
            display: block;
            padding: 15px 25px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            background: transparent;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: rgba(139, 90, 43, 0.8);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .logout-btn {
            margin-top: 50px;
            margin-left: 15px;
            margin-right: 15px;
        }

        .logout-link {
            display: block;
            padding: 15px 25px;
            background: linear-gradient(135deg, #D2691E 0%, #B8860B 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            width: 100%;
            cursor: pointer;
        }

        .logout-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .content-area {
            flex: 1;
            background: #F5F5F0;
            padding: 30px;
            overflow-y: auto;
        }

        .dashboard-header {
            background: linear-gradient(135deg, #6B4423 0%, #5D4037 100%);
            color: white;
            padding: 25px 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .dashboard-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .dashboard-subtitle {
            font-size: 16px;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 70px;
        }

        .stat-card {
            background: linear-gradient(135deg, #6B4423 0%, #5D4037 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 8px;
            display: block;
        }

        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }

        .table-section {
            background-color: #BBB5AC;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .table-title {
            font-size: 20px;
            font-weight: bold;
            color: #3E2723;
            margin-bottom: 20px;
        }

        .custom-table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
        }

        .table-header {
            background: linear-gradient(135deg, #6B4423 0%, #5D4037 100%);
            color: white;
        }

        .table-header th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        .table-body tr {
            border-bottom: 1px solid #E0E0E0;
            transition: background-color 0.2s ease;
        }

        .table-body tr:hover {
            background-color: #F9F9F9;
        }

        .table-body tr:last-child {
            border-bottom: none;
        }

        .table-body td {
            padding: 15px 20px;
            color: #333;
            font-size: 14px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-kritis {
            background: #FFEBEE;
            color: #C62828;
        }

        .status-rendah {
            background: #FFF3E0;
            color: #EF6C00;
        }

        .status-aman {
            background: #E8F5E8;
            color: #2E7D32;
        }

        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                padding: 20px 0;
            }
            
            .sidebar-nav {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                padding: 0 15px;
            }
            
            .nav-item {
                flex: 1;
                min-width: 150px;
                margin-bottom: 0;
            }
            
            .logout-btn {
                margin-top: 20px;
                flex: 1;
                min-width: 200px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .content-area {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    @if (Auth::check())
        <div class="main-container">
            <div class="sidebar">
                <div class="sidebar-header">
                    <div class="sidebar-title">UD. Kimia Utama Sari</div>
                    <div class="sidebar-subtitle">Sistem Inventori</div>
                </div>
                
                <nav class="sidebar-nav">
                    <div class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            Dashboard
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                            Manajemen Barang
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('transaksi-masuk.index') }}" class="nav-link {{ request()->routeIs('transaksi-masuk.*') ? 'active' : '' }}">
                            Barang masuk
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('transaksi-keluar.index') }}" class="nav-link {{ request()->routeIs('transaksi-keluar.*') ? 'active' : '' }}">
                            Barang keluar
                        </a>
                    </div>
                    @can('view-report')
                        <div class="nav-item">
                            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                                Laporan
                            </a>
                        </div>
                    @endcan
                    @hasrole('owner')
                        <div class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                Pengelolaan pengguna
                            </a>
                        </div>
                    @endhasrole
                </nav>
                
                <div class="logout-btn">
                    <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                        @csrf
                        <button type="submit" class="logout-link">
                            LOGOUT
                        </button>
                    </form>
                </div>
            </div>

            <div class="content-area">
                @yield('content')
            </div>
        </div>
    @else 
        @yield('content')
    @endif
</body>
</html>