@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Laporan Pembayaran</h5>

        <a href="{{ route('admin.payments.exportPdf') }}" class="btn btn-danger btn-sm">
            Export PDF
        </a>
    </div>

    <div class="card-body">

        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-3">
                <select name="jurusan" class="form-control">
                    <option value="">- Semua Jurusan -</option>
                    @foreach (\App\Models\Jurusan::all() as $jurusan)
                        <option value="{{ $jurusan->id }}"
                            {{ request('jurusan') == $jurusan->id ? 'selected' : '' }}>
                            {{ $jurusan->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select name="status" class="form-control">
                    <option value="">- Semua Status -</option>
                    <option value="paid" {{ request('status')=='paid' ? 'selected':'' }}>Lunas</option>
                    <option value="waiting_verification" {{ request('status')=='waiting_verification' ? 'selected':'' }}>Menunggu</option>
                    <option value="rejected" {{ request('status')=='rejected' ? 'selected':'' }}>Ditolak</option>
                    <option value="unpaid" {{ request('status')=='unpaid' ? 'selected':'' }}>Belum Bayar</option>
                </select>
            </div>

            <div class="col-md-2">
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>

            <div class="col-md-2">
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary btn-sm">Filter</button>
            </div>
        </form>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payments as $p)
                    <tr>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ optional(optional($p->user->biodata)->major)->name }}</td>
                        <td>{{ $p->status }}</td>
                        <td>{{ $p->method }}</td>
                        <td>Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                        <td>{{ $p->updated_at->format('d-m-Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
