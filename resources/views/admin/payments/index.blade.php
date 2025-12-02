@extends('layouts.dashboard')

@section('title', 'Pembayaran Siswa')

@section('content')
<div class="pc-content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Pembayaran</h5>

                    <form class="d-flex" method="GET" action="{{ route('admin.payments.index') }}">
                        <select name="status" class="form-select form-select-sm me-2">
                            <option value="">- Status -</option>
                            <option value="unpaid" {{ request('status')=='unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                            <option value="waiting_verification" {{ request('status')=='waiting_verification' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="paid" {{ request('status')=='paid' ? 'selected' : '' }}>Lunas</option>
                            <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>

                        <select name="method" class="form-select form-select-sm me-2">
                            <option value="">- Metode -</option>
                            <option value="cash" {{ request('method')=='cash' ? 'selected' : '' }}>Tunai</option>
                            <option value="transfer" {{ request('method')=='transfer' ? 'selected' : '' }}>Transfer</option>
                        </select>

                        <button class="btn btn-sm btn-primary" type="submit">Filter</button>
                    </form>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Updated</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $payment)
                                <tr>
                                    <td>{{ $loop->iteration + ($payments->currentPage() - 1) * $payments->perPage() }}</td>
                                    <td>{{ $payment->user->biodata->nisn ?? '-' }}</td>
                                    <td>{{ $payment->user->name }}</td>
                                    <td>{{ $payment->user->biodata->jurusan->nama_jurusan ?? $payment->user->biodata->jurusan->name ?? '-' }}</td>
                                    <td>
                                        @if($payment->method === 'cash') Tunai
                                        @elseif($payment->method === 'transfer') Transfer
                                        @else -
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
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
                                    <td>{{ $payment->updated_at->format('d-m-Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-outline-primary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Belum ada data pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $payments->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
