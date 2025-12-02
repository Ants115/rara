<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'PPDB Online')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Kalau kamu sudah pakai CSS utama, bisa link-kan di sini --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
</head>
<body>

    {{-- Navbar sederhana (opsional, bisa kamu modifikasi nanti) --}}
    <header style="padding: 10px 20px; background: #f5f5f5; margin-bottom: 20px;">
        <strong>PPDB Online</strong>
        <span style="margin-left: 20px;">
            <a href="{{ route('dashboard') }}">Dashboard</a> |
            <a href="{{ route('user.biodata') }}">Biodata</a> |
            <a href="{{ route('user.status') }}">Status Seleksi</a> |
            <a href="{{ route('user.payment.index') }}">Pembayaran</a> |
            <a href="{{ route('user.daftar_ulang') }}" class="nav-link">
        <span class="nav-icon"><i class="ti ti-file-text"></i></span>
        <span class="nav-text">Daftar Ulang</span>
           </a>
        </span>
    </header>

    <main style="max-width: 900px; margin: 0 auto; padding: 0 15px;">
        @yield('content')
    </main>

    {{-- Script JS kalau ada, bisa ditambahkan di sini --}}
    {{-- <script src="{{ asset('js/app.js') }}"></script> --}}
</body>
</html>
