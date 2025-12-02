@extends('layouts.dashboard')


@section('title', 'Pembayaran Pendaftaran')

@section('content')
<div class="pc-content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Pembayaran Pendaftaran</h5>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <p><strong>Nama:</strong> {{ $user->name }}</p>
                    <p><strong>NISN:</strong> {{ $biodata->nisn ?? '-' }}</p>
                    <p>
    <strong>Biaya:</strong>
    Rp {{ number_format($payment->amount, 0, ',', '.') }}
</p>

                    <p>
                        <strong>Biaya:</strong>
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </p>
                    <p>
                        <strong>Status Pembayaran:</strong>
                        @switch($payment->status)
                            @case(\App\Models\Payment::STATUS_UNPAID) Belum Bayar @break
                            @case(\App\Models\Payment::STATUS_WAITING) Menunggu Verifikasi @break
                            @case(\App\Models\Payment::STATUS_PAID) Lunas @break
                            @case(\App\Models\Payment::STATUS_REJECTED) Ditolak @break
                        @endswitch
                    </p>

                    @if ($payment->status !== \App\Models\Payment::STATUS_PAID)
                        <hr>
                        <h6>Pilih Metode Pembayaran</h6>
                        <form action="{{ route('user.payment.method') }}" method="POST" class="mb-3">
                            @csrf
                            <div class="mb-2">
                                <label class="me-3">
                                    <input type="radio" name="method" value="cash"
                                           {{ $payment->method === 'cash' ? 'checked' : '' }}>
                                    Tunai di Sekolah
                                </label>
                                <label>
                                    <input type="radio" name="method" value="transfer"
                                           {{ $payment->method === 'transfer' ? 'checked' : '' }}>
                                    Transfer Bank
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Metode</button>
                        </form>
                    @endif

                    @if ($payment->method === \App\Models\Payment::METHOD_CASH)
                        <hr>
                        <h6>Instruksi Pembayaran Tunai</h6>
                        <p>
                            Silakan datang ke sekolah dengan membawa nomor pendaftaran
                            <strong>{{ $biodata->registration_number ?? $biodata->nisn ?? '-' }}</strong>
                            dan membayar sebesar
                            <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                            ke bagian Tata Usaha.
                        </p>
                    @elseif ($payment->method === \App\Models\Payment::METHOD_TRANSFER)
                        <hr>
                        <h6>Instruksi Pembayaran Transfer</h6>
                        <p>Silakan transfer ke rekening berikut (contoh, sesuaikan dengan data sekolah):</p>
                        <ul>
                            <li>Bank: BRI</li>
                            <li>No. Rekening: 1234 5678 9012</li>
                            <li>Atas Nama: SMK Contoh PPDB</li>
                            <li>Berita: NISN / Nama Siswa</li>
                        </ul>

                        <h6>Upload Bukti Transfer</h6>
                        <form action="{{ route('user.payment.proof') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-2">
                                <input type="file" name="proof" class="form-control" required>
                                <small class="form-text text-muted">
                                    Format: JPG, JPEG, PNG, PDF. Maksimal 2MB.
                                </small>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Upload Bukti</button>
                        </form>

                        @if ($payment->proof_file)
                            <p class="mt-2">
                                Bukti terakhir diupload:
                                {{ $payment->updated_at->format('d-m-Y H:i') }}
                            </p>
                        @endif
                    @endif

                    @if ($payment->status === \App\Models\Payment::STATUS_PAID)
                        <hr>
                        <p>
                            Pembayaran sudah <strong>LUNAS</strong>.<br>
                            Silakan lanjut ke menu <strong>Daftar Ulang</strong> atau
                            cetak kartu pendaftaran.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
