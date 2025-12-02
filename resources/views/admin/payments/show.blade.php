@extends('layouts.dashboard')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="pc-content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail Pembayaran</h5>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th style="width:150px;">Nama</th>
                                    <td>{{ $payment->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>NISN</th>
                                    <td>{{ $payment->user->biodata->nisn ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jurusan</th>
                                    <td>{{ $payment->user->biodata->jurusan->nama_jurusan ?? $payment->user->biodata->jurusan->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Nominal</th>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th style="width:150px;">Metode</th>
                                    <td>
                                        @if($payment->method === 'cash') Tunai
                                        @elseif($payment->method === 'transfer') Transfer
                                        @else -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @php($status = $payment->status)
                                        @if($status === 'unpaid')
                                            <span class="badge bg-secondary">Belum Bayar</span>
                                        @elseif($status === 'waiting_verification')
                                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                        @elseif($status === 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                        @elseif($status === 'rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Terakhir Update</th>
                                    <td>{{ $payment->updated_at->format('d-m-Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Diverifikasi oleh</th>
                                    <td>{{ $payment->verifier->name ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h6>Bukti Pembayaran</h6>
                    @if($payment->proof_file)
                        <p>
                            <a href="{{ asset('storage/' . $payment->proof_file) }}" target="_blank"
                               class="btn btn-sm btn-outline-primary">
                                Lihat / Download Bukti
                            </a>
                        </p>
                    @else
                        <p class="text-muted">Belum ada bukti pembayaran yang diupload.</p>
                    @endif

                    <hr>

                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <form action="{{ route('admin.payments.approve', $payment) }}" method="POST"
                                  onsubmit="return confirm('Tandai pembayaran ini sebagai LUNAS (Transfer)?');">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    Tandai Lunas (Transfer)
                                </button>
                            </form>
                        </div>

                        <div class="col-md-4 mb-2">
                            <form action="{{ route('admin.payments.cashPaid', $payment) }}" method="POST"
                                  onsubmit="return confirm('Tandai pembayaran ini sebagai LUNAS (Tunai)?');">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">
                                    Tandai Lunas (Tunai)
                                </button>
                            </form>
                        </div>

                        <div class="col-md-4 mb-2">
                            <form action="{{ route('admin.payments.reject', $payment) }}" method="POST">
                                @csrf
                                <div class="mb-1">
                                    <textarea name="notes" class="form-control" rows="2"
                                              placeholder="Alasan penolakan" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger w-100">
                                    Tolak Pembayaran
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
