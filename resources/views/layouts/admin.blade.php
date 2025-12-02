<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin PPDB')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tambahkan Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f5f6fa;
        }
        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #343a40;
            padding-top: 20px;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 14px;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .content {
            margin-left: 230px;
            padding: 25px;
        }
    </style>
</head>
<body>

    {{-- Sidebar Admin --}}
    <div class="sidebar">
        <h5 class="text-center text-white mb-3">ADMIN PANEL</h5>

        <a href="{{ route('admin.verifikasi') }}">Verifikasi Data</a>
        <a href="{{ route('admin.kuota') }}">Kuota & Waktu</a>
        <a href="{{ route('admin.seleksi') }}">Seleksi</a>
        <a href="{{ route('admin.pengumuman') }}">Pengumuman</a>
        <a href="{{ route('admin.laporan') }}">Laporan</a>
        <a href="{{ route('admin.payments.index') }}">Pembayaran</a>
        
        <hr class="bg-light">

        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </div>

    {{-- Konten Halaman --}}
    <div class="content">
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
