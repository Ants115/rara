@extends('layouts.dashboard')
@section('title', 'Manajemen Kuota & Waktu')
@section('content')
<div class="pc-content">
    <div class="row">
        <div class="col-xl-12">
            <h2>Manajemen Kuota, Jurusan & Waktu PPDB</h2>
            <hr>
            
            <div class="card">
                <div class="card-header"><h5>Periode Pendaftaran</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.kuota.waktu') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Status PPDB</label>
                            <select class="form-select" name="status">
                                <option value="buka" {{ ($settings['status_ppdb'] ?? '') == 'buka' ? 'selected' : '' }}>Buka Pendaftaran (Aktif)</option>
                                <option value="tutup" {{ ($settings['status_ppdb'] ?? '') == 'tutup' ? 'selected' : '' }}>Tutup Pendaftaran (Non-aktif)</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Mulai</label>
                                <input type="date" class="form-control" name="tanggal_mulai" value="{{ $settings['tgl_mulai'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Selesai</label>
                                <input type="date" class="form-control" name="tanggal_selesai" value="{{ $settings['tgl_selesai'] ?? '' }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Pengaturan Waktu</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5>Daftar Jurusan dan Kuota</h5></div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Jurusan</th>
                                <th>Kode</th>
                                <th>Kuota Max</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jurusans as $jurusan)
                            <tr>
                                <td>{{ $jurusan->nama_jurusan }}</td>
                                <td>{{ $jurusan->kode }}</td>
                                <td>
                                    <form action="{{ route('admin.jurusan.update', $jurusan->id) }}" method="POST" class="d-flex">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="kuota" class="form-control me-2" value="{{ $jurusan->kuota }}" style="width: 100px;">
                                        <button type="submit" class="btn btn-sm btn-success">Update</button>
                                    </form>
                                </td>
                                <td>-</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <hr>
                    <h6>Tambah Jurusan Baru</h6>
                    <form action="{{ route('admin.jurusan.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <input type="text" name="nama_jurusan" class="form-control" placeholder="Nama Jurusan (Cth: Tata Boga)">
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="kode" class="form-control" placeholder="Kode (TBG)">
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="kuota" class="form-control" placeholder="Kuota">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-info">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection