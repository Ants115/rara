@extends('layouts.dashboard')

@section('title', 'Status Pendaftaran')

@section('content')
<div class="pc-content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Status Pendaftaran</h5>
                </div>
                <div class="card-body text-center">

                    {{-- Pesan sukses / error --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($biodata->status_pendaftaran == 'pending')
                        <i class="bi bi-hourglass-split text-warning" style="font-size: 3rem;"></i>
                        <h4 class="text-warning mt-3">Menunggu Verifikasi</h4>
                        <p>Data Anda sudah terkirim, silakan menunggu verifikasi panitia.</p>

                    @elseif($biodata->status_pendaftaran == 'verified' || $biodata->status_pendaftaran == 'accepted')
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                        <h4 class="text-success mt-3">Berkas Valid / Terverifikasi!</h4>

                        @if($payment && $payment->status === 'paid')
                            <p>
                                Berkas Anda sudah terverifikasi dan pembayaran
                                <strong>LUNAS</strong>. Silakan cetak kartu pendaftaran dan
                                lanjut ke proses daftar ulang.
                            </p>

                            <a href="{{ route('user.cetak') }}" class="btn btn-primary mt-2">
                                Cetak Kartu Pendaftaran
                            </a>

                            <a href="{{ route('user.daftar_ulang') }}" class="btn btn-outline-success mt-2">
                                Pergi ke Daftar Ulang
                            </a>
                        @else
                            <p>
                                Berkas Anda sudah terverifikasi.  
                                Namun pembayaran belum dinyatakan <strong>LUNAS</strong>.
                                Silakan selesaikan pembayaran terlebih dahulu.
                            </p>

                            <a href="{{ route('user.payment.index') }}" class="btn btn-warning mt-2">
                                Pergi ke Halaman Pembayaran
                            </a>
                        @endif

                    @elseif($biodata->status_pendaftaran == 'rejected')
                        <i class="bi bi-x-circle-fill text-danger" style="font-size: 3rem;"></i>
                        <h4 class="text-danger mt-3">Ditolak / Perlu Perbaikan</h4>
                        <p>Silakan perbaiki data di menu Biodata.</p>
                        <a href="{{ route('user.biodata') }}" class="btn btn-warning mt-2">
                            Perbaiki Biodata
                        </a>
                    @endif

                    <p class="mt-4 mb-0 text-muted">
                        No. Pendaftaran:
                        <strong>{{ $biodata->registration_number ?? $biodata->nisn }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
