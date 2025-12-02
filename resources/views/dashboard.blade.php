@extends('layouts.dashboard')
@section('title', 'Dashboard Siswa')
@section('content')

<div class="pc-content">
    <div class="row">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h3 class="text-white">Halo, {{ Auth::user()->name }}! 👋</h3>
                    <p class="mb-0">Selamat datang di PPDB SMK Sejahtera. Silakan lengkapi data diri Anda untuk mendaftar.</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Informasi Pendaftaran</h5>
                    @if(($settings['status_ppdb'] ?? '') == 'buka')
                        <span class="badge bg-success">PENDAFTARAN DIBUKA</span>
                    @else
                        <span class="badge bg-danger">PENDAFTARAN DITUTUP</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-6 border-end">
                            <h6 class="text-muted">Tanggal Mulai</h6>
                            <h4><i class="bi bi-calendar-check text-primary"></i> 
                                {{ isset($settings['tgl_mulai']) ? \Carbon\Carbon::parse($settings['tgl_mulai'])->isoFormat('D MMMM Y') : '-' }}
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Tanggal Selesai</h6>
                            <h4><i class="bi bi-calendar-x text-danger"></i> 
                                {{ isset($settings['tgl_selesai']) ? \Carbon\Carbon::parse($settings['tgl_selesai'])->isoFormat('D MMMM Y') : '-' }}
                            </h4>
                        </div>
                    </div>
                    <hr>
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-info-circle"></i> Pastikan Anda melakukan <strong>Finalisasi Data</strong> sebelum tanggal selesai.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header"><h5>Status Anda</h5></div>
                <div class="card-body text-center">
                    @if($biodata)
                        @if($biodata->status_pendaftaran == 'pending')
                            <div class="my-3"><i class="bi bi-hourglass-split text-warning" style="font-size: 3rem;"></i></div>
                            <h5 class="text-warning">Menunggu Verifikasi</h5>
                            <p class="small">Data sudah dikirim. Pantau terus halaman status.</p>
                        
                        @elseif($biodata->status_pendaftaran == 'verified')
                            <div class="my-3"><i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i></div>
                            <h5 class="text-success">Terverifikasi</h5>
                            <a href="{{ route('user.status') }}" class="btn btn-primary btn-sm mt-2">Cetak Bukti</a>
                        
                        @elseif($biodata->status_pendaftaran == 'rejected')
                            <div class="my-3"><i class="bi bi-x-circle-fill text-danger" style="font-size: 3rem;"></i></div>
                            <h5 class="text-danger">Ditolak / Revisi</h5>
                            <a href="{{ route('user.biodata') }}" class="btn btn-warning btn-sm mt-2">Perbaiki Data</a>
                        @endif
                    @else
                        <div class="my-3"><i class="bi bi-pencil-square text-secondary" style="font-size: 3rem;"></i></div>
                        <h5>Belum Mendaftar</h5>
                        <a href="{{ route('user.biodata') }}" class="btn btn-primary mt-2">Isi Formulir Sekarang</a>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection