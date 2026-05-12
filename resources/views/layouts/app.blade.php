<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Frozeria Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background-color: #fafbff;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', -apple-system, BlinkMacSystemFont, Arial, sans-serif;
            color: #404d61;
            line-height: 1.6;
        }
        .navbar {
            background: #2d5a8c;
            box-shadow: 0 2px 12px rgba(45, 90, 140, 0.12);
            border-bottom: none;
            padding: 1rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.3rem;
            color: #ffffff !important;
            letter-spacing: -0.3px;
            font-style: italic;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            margin: 0 0.6rem;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            padding-bottom: 0.5rem;
        }
        .nav-link:hover {
            color: #ffffff !important;
            opacity: 1;
        }
        .nav-link.active {
            color: #ffffff !important;
            border-bottom: 3px solid #fbbf24;
        }
        .main-container {
            padding: 2rem 0;
            min-height: 100vh;
        }
        .card {
            border: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            border-radius: 10px;
            transition: all 0.3s ease;
            background: white;
            border-top: 3px solid transparent;
        }
        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-1px);
        }
        .stat-card {
            color: white;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .stat-card-1 {
            background: #3b82f6;
        }
        .stat-card-2 {
            background: #2563eb;
        }
        .stat-card-3 {
            background: #1d4ed8;
        }
        .stat-card-4 {
            background: #1e40af;
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 700;
            letter-spacing: -1px;
        }
        .stat-label {
            font-size: 0.95rem;
            opacity: 0.9;
            font-weight: 500;
        }
        .badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }
        .btn-primary {
            background-color: #2d5a8c;
            border-color: #2d5a8c;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            padding: 0.6rem 1.2rem;
            box-shadow: 0 2px 8px rgba(45, 90, 140, 0.2);
        }
        .btn-primary:hover {
            background-color: #1e3a5f;
            border-color: #1e3a5f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(45, 90, 140, 0.3);
        }
        .btn-secondary {
            background-color: #f0f4f9;
            border-color: #f0f4f9;
            color: #404d61;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-secondary:hover {
            background-color: #e0e7f0;
            border-color: #e0e7f0;
            color: #404d61;
        }
        .btn-outline-primary {
            color: #2d5a8c;
            border-color: #2d5a8c;
        }
        .btn-outline-primary:hover {
            background-color: #2d5a8c;
            border-color: #2d5a8c;
            color: white;
        }
        .btn-action {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-info {
            background-color: #06b6d4;
            color: white;
            border: none;
        }
        .btn-info:hover {
            background-color: #0891b2;
            color: white;
        }
        .btn-warning {
            background-color: #f59e0b;
            color: white;
            border: none;
        }
        .btn-warning:hover {
            background-color: #d97706;
            color: white;
        }
        .btn-danger {
            background-color: #ef4444;
            color: white;
            border: none;
        }
        .btn-danger:hover {
            background-color: #dc2626;
            color: white;
        }
        .alert {
            border: none;
            border-left: 4px solid;
            border-radius: 8px;
            font-weight: 500;
        }
        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border-left-color: #10b981;
        }
        .alert-danger {
            background-color: #fef2f2;
            color: #7f1d1d;
            border-left-color: #ef4444;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid #e5e7eb;
            background-color: #f9fafb;
            color: #404d61;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-control::placeholder {
            color: #9ca3af;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2d5a8c;
            box-shadow: 0 0 0 0.2rem rgba(45, 90, 140, 0.1);
            background-color: white;
        }
        .table {
            border-collapse: separate;
            border-spacing: 0;
        }
        .table th {
            background-color: #f3f4f6;
            color: #1f2937;
            font-weight: 700;
            border: none;
            border-bottom: 2px solid #e5e7eb;
            padding: 1rem;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
        }
        .table td {
            border: none;
            border-bottom: 1px solid #f3f4f6;
            padding: 1rem;
            vertical-align: middle;
        }
        .table tbody tr:hover {
            background-color: #f9fafb;
        }
        .badge {
            font-weight: 600;
            padding: 0.5rem 0.8rem;
            border-radius: 6px;
            font-size: 0.85rem;
        }
        .badge.bg-success {
            background-color: #d1fae5 !important;
            color: #065f46;
        }
        .badge.bg-danger {
            background-color: #fee2e2 !important;
            color: #7f1d1d;
        }
        .badge.bg-warning {
            background-color: #fef3c7 !important;
            color: #92400e;
        }
        .badge.bg-info {
            background-color: #cffafe !important;
            color: #164e63;
        }
        h1, h2, h3, h4, h5, h6 {
            color: #1f2937;
            font-weight: 700;
            letter-spacing: -0.3px;
        }
        .page-title {
            color: #1f2937;
            font-weight: 700;
            margin-bottom: 0.5rem;
            font-size: 1.75rem;
        }
        .page-subtitle {
            color: #6b7280;
            font-size: 0.95rem;
            font-weight: 500;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="bi bi-snowflake"></i> Frozeria Stock
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('kategori*') ? 'active' : '' }}" href="/kategori">
                            <i class="bi bi-tags"></i> Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('barang*') ? 'active' : '' }}" href="/barang">
                            <i class="bi bi-box-seam"></i> Data Barang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('bantuan*') ? 'active' : '' }}" href="/bantuan">
                            <i class="bi bi-question-circle"></i> Bantuan
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <div class="container-fluid">
            <!-- Alert Messages -->
            @if($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> <strong>Berhasil!</strong> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($message = Session::get('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle"></i> <strong>Gagal!</strong> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="modalHapus" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle"></i> Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning mb-3" role="alert">
                        <i class="bi bi-exclamation-circle"></i> <strong>Peringatan!</strong>
                    </div>
                    <p>Anda yakin ingin menghapus <strong id="namaItemHapus" style="color: #dc3545;"></strong>?</p>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-top: 15px;">
                        <i class="bi bi-info-circle"></i>
                        <strong>Informasi Penting:</strong>
                        <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                            <li>Data akan dihapus secara permanen dari sistem</li>
                            <li>Tidak dapat membatalkan atau mengembalikan data</li>
                            <li>Semua informasi yang terkait akan ikut hilang</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapus" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function konfirmasiHapus(url, nama) {
            document.getElementById('namaItemHapus').textContent = nama;
            document.getElementById('formHapus').action = url;
            new bootstrap.Modal(document.getElementById('modalHapus')).show();
        }
    </script>
    @yield('scripts')
</body>
</html>
