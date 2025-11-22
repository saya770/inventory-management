<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #2c3e50 !important;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        .sidebar {
            background-color: #34495e;
            min-height: 100vh;
            color: white;
        }
        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        .sidebar a:hover {
            background-color: #2c3e50;
            border-left-color: #3498db;
            color: #3498db;
        }
        .sidebar a.active {
            background-color: #2c3e50;
            border-left-color: #3498db;
            color: #3498db;
        }
        .sidebar .menu-title {
            font-size: 12px;
            text-transform: uppercase;
            color: #95a5a6;
            padding: 10px 15px;
            margin-top: 10px;
            margin-bottom: 5px;
        }
        .main-content {
            padding: 20px;
        }
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.1);
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
        }
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        .stat-card {
            border-left: 4px solid #3498db;
            border-radius: 4px;
        }
        .stat-card .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
        }
        .stat-card .stat-label {
            color: #7f8c8d;
            font-size: 14px;
        }
        .table thead th {
            background-color: #f8f9fa;
            border-top: none;
            color: #2c3e50;
            font-weight: 600;
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-boxes"></i> Inventory System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="p-3">
                    <strong>Menu</strong>
                </div>
                <div class="menu-title">Dashboard</div>
                <a href="{{ route('dashboard') }}" class="@if(request()->routeIs('dashboard')) active @endif">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>

                @if(auth()->user()->isAdmin())
                    <div class="menu-title">Management</div>
                    <a href="{{ route('categories.index') }}" class="@if(request()->routeIs('categories.*')) active @endif">
                        <i class="fas fa-tags"></i> Kategori
                    </a>
                    <a href="{{ route('products.index') }}" class="@if(request()->routeIs('products.*')) active @endif">
                        <i class="fas fa-box"></i> Produk
                    </a>

                    <div class="menu-title">Reports</div>
                    <a href="{{ route('reports.stock') }}" class="@if(request()->routeIs('reports.stock')) active @endif">
                        <i class="fas fa-warehouse"></i> Laporan Stok
                    </a>
                    <a href="{{ route('reports.stock-movement') }}" class="@if(request()->routeIs('reports.stock-movement')) active @endif">
                        <i class="fas fa-history"></i> Pergerakan Stok
                    </a>
                    <a href="{{ route('reports.stock-in') }}" class="@if(request()->routeIs('reports.stock-in')) active @endif">
                        <i class="fas fa-arrow-down"></i> Stok Masuk
                    </a>
                    <a href="{{ route('reports.stock-out') }}" class="@if(request()->routeIs('reports.stock-out')) active @endif">
                        <i class="fas fa-arrow-up"></i> Stok Keluar
                    </a>
                @elseif(auth()->user()->isWarehouse())
                    <div class="menu-title">Inventory</div>
                    <a href="{{ route('stock-in.index') }}" class="@if(request()->routeIs('stock-in.*')) active @endif">
                        <i class="fas fa-arrow-down"></i> Stok Masuk
                    </a>
                    <a href="{{ route('stock-out.index') }}" class="@if(request()->routeIs('stock-out.*')) active @endif">
                        <i class="fas fa-arrow-up"></i> Stok Keluar
                    </a>
                @endif
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terjadi kesalahan!</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>
