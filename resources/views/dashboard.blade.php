@extends('layouts.dashboard')
@section('title', 'Dashboard Siswa')
@section('content')

<div class="pc-content">

    <div class="row">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h3 class="text-white">Halo, {{ Auth::user()->name }}! 👋</h3>
                    <p class="mb-0">Selamat datang di PPDB SMK Sejahtera.</p>
                </div>
            </div>
        </div>

        {{-- Informasi tanggal PPDB --}}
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
                            <h4>
                                {{ isset($settings['tgl_mulai']) ? \Carbon\Carbon::parse($settings['tgl_mulai'])->isoFormat('D MMMM Y') : '-' }}
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Tanggal Selesai</h6>
                            <h4>
                                {{ isset($settings['tgl_selesai']) ? \Carbon\Carbon::parse($settings['tgl_selesai'])->isoFormat('D MMMM Y') : '-' }}
                            </h4>
                        </div>
                    </div>
                    <hr>
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-info-circle"></i> Pastikan Anda melakukan finalisasi data sebelum tanggal selesai.
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Pendaftaran --}}
        <div class="col-md-4">

            {{-- STATUS PENDAFTARAN --}}
            <div class="card mb-3">
                <div class="card-header"><h5>Status Anda</h5></div>
                <div class="card-body text-center">

                    @if($biodata)
                        @if($biodata->status_pendaftaran == 'pending')
                            <h5 class="text-warning">Menunggu Verifikasi</h5>
                        @elseif($biodata->status_pendaftaran == 'verified')
                            <h5 class="text-success">Terverifikasi</h5>
                            <a href="{{ route('user.status') }}" class="btn btn-primary btn-sm mt-2">Cetak Bukti</a>
                        @elseif($biodata->status_pendaftaran == 'rejected')
                            <h5 class="text-danger">Ditolak / Revisi</h5>
                            <a href="{{ route('user.biodata') }}" class="btn btn-warning btn-sm mt-2">Perbaiki Data</a>
                        @endif
                    @else
                        <h5>Belum Mendaftar</h5>
                        <a href="{{ route('user.biodata') }}" class="btn btn-primary mt-2">Isi Formulir Sekarang</a>
                    @endif
                </div>
            </div>

            {{-- STATUS PEMBAYARAN --}}
            <div class="card mb-3">
                <div class="card-header"><h5>Status Pembayaran</h5></div>
                <div class="card-body text-center">

                @php
    $payment = \App\Models\Payment::where('user_id', Auth::id())->first();
@endphp

@if(!$payment)
    <div class="alert alert-warning">Anda belum memilih metode pembayaran.</div>
@elseif($payment->status === 'unpaid')
    <div class="alert alert-danger">Belum bayar. Silakan lakukan pembayaran.</div>
@elseif($payment->status === 'waiting_verification')
    <div class="alert alert-info">Menunggu verifikasi pembayaran.</div>
@elseif($payment->status === 'rejected')
    <div class="alert alert-danger">Pembayaran ditolak. Harap upload ulang bukti.</div>
@elseif($payment->status === 'paid')
    <div class="alert alert-success">Pembayaran LUNAS.</div>
@endif

                </div>
            </div>

        </div>

    </div>
</div>

@endsection
