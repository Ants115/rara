@extends('layouts.dashboard')

@section('title', 'Daftar Ulang Siswa')

@section('content')
<div class="pc-content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Daftar Ulang Siswa Baru</h5>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <p>
                        Hai <strong>{{ Auth::user()->name }}</strong>, status Anda sudah
                        <strong>LULUS / DITERIMA</strong> dan pembayaran <strong>LUNAS</strong>.
                    </p>

                    <hr>

                    <h6>Langkah-Langkah:</h6>
                    <ol>
                        <li>Cetak kartu pendaftaran (jika belum) dari menu Status Seleksi.</li>
                        <li>Siapkan fotokopi dokumen (KK, ijazah, akta, dsb.) sesuai ketentuan.</li>
                        <li>Datang ke sekolah pada jadwal yang ditentukan dengan membawa:
                            <ul>
                                <li>Kartu pendaftaran</li>
                                <li>Bukti pembayaran</li>
                                <li>Berkas asli dan fotokopi</li>
                            </ul>
                        </li>
                        <li>Lakukan verifikasi berkas di panitia dan pengukuhan sebagai siswa baru.</li>
                    </ol>

                    <div class="mt-3">
                        <a href="{{ route('user.status') }}" class="btn btn-primary btn-sm">
                            Kembali ke Status
                        </a>
                        <a href="{{ route('user.cetak') }}" class="btn btn-outline-secondary btn-sm">
                            Cetak Kartu Lagi
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
