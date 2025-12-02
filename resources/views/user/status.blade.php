@extends('layouts.dashboard')
@section('title', 'Status Pendaftaran')
@section('content')

<div class="pc-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                        <li class="breadcrumb-item">Status</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h2 class="mb-0">Status Pendaftaran</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center shadow-sm">
                <div class="card-header">
                    Detail Status Siswa
                </div>
                <div class="card-body p-5">
                    
                    {{-- LOGIKA TAMPILAN BERDASARKAN STATUS --}}

                    @if($biodata->status_pendaftaran == 'pending')
                        <div class="mb-4">
                            <i class="bi bi-hourglass-split text-warning" style="font-size: 4rem;"></i>
                        </div>
                        <h3 class="card-title text-warning">Menunggu Verifikasi</h3>
                        <p class="card-text">Data Anda sedang diperiksa oleh Panitia PPDB. Mohon cek secara berkala.</p>
                        <button class="btn btn-secondary" disabled>Cetak Bukti Belum Tersedia</button>

                    @elseif($biodata->status_pendaftaran == 'verified')
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                        </div>
                        <h3 class="card-title text-success">Berkas Valid / Terverifikasi!</h3>
                        <p class="card-text">Selamat! Data administratif Anda dinyatakan lengkap dan valid.</p>
                        <p>Silakan unduh Kartu Bukti Pendaftaran di bawah ini untuk dibawa saat tes/daftar ulang.</p>
                        
                        <a href="{{ route('user.cetak') }}" target="_blank" class="btn btn-primary btn-lg">
                            <i class="bi bi-printer"></i> Cetak Kartu Pendaftaran
                        </a>

                    @elseif($biodata->status_pendaftaran == 'rejected')
                        <div class="mb-4">
                            <i class="bi bi-x-circle-fill text-danger" style="font-size: 4rem;"></i>
                        </div>
                        <h3 class="card-title text-danger">Berkas Perlu Perbaikan</h3>
                        <p class="card-text">Mohon maaf, ada data yang tidak sesuai. Silakan perbaiki biodata Anda dan hubungi admin.</p>
                        <a href="{{ route('user.biodata') }}" class="btn btn-warning">Perbaiki Biodata</a>

                    @endif

                </div>
                <div class="card-footer text-muted">
                    No. Pendaftaran: {{ $biodata->nisn }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection