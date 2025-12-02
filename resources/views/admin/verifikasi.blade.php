@extends('layouts.dashboard')
@section('title', 'Verifikasi Berkas Siswa')
@section('content')

<div class="pc-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h2 class="mb-0">Verifikasi Berkas Pendaftar</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Daftar Calon Siswa Masuk</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="table-verifikasi">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>NISN</th>
                                    <th>Nama Lengkap</th>
                                    <th>Asal Sekolah</th>
                                    <th>Jurusan</th>
                                    <th>Status Saat Ini</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendaftar as $siswa)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $siswa->nisn }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($siswa->foto_siswa)
                                                <img src="{{ asset('storage/' . $siswa->foto_siswa) }}" alt="Foto" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;">?</div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $siswa->nama_lengkap }}</h6>
                                                <small class="text-muted">{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $siswa->asal_sekolah }}</td>
                                    <td><span class="badge bg-primary">{{ $siswa->pilihan_jurusan }}</span></td>
                                    <td>
                                        @if($siswa->status_pendaftaran == 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                        @elseif($siswa->status_pendaftaran == 'verified')
                                            <span class="badge bg-success">Berkas Valid</span>
                                        @elseif($siswa->status_pendaftaran == 'accepted')
                                            <span class="badge bg-success">Diterima</span>
                                        @elseif($siswa->status_pendaftaran == 'rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalVerif{{ $siswa->id }}">
                                            <i class="bi bi-eye"></i> Cek Berkas
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalVerif{{ $siswa->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Verifikasi: {{ $siswa->nama_lengkap }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <ul class="nav nav-tabs mb-3" id="myTab{{ $siswa->id }}" role="tablist">
                                                    <li class="nav-item">
                                                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#data{{ $siswa->id }}" type="button">Data Diri</button>
                                                    </li>
                                                    <li class="nav-item">
                                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#ortu{{ $siswa->id }}" type="button">Orang Tua</button>
                                                    </li>
                                                    <li class="nav-item">
                                                        <button class="nav-link fw-bold text-primary" data-bs-toggle="tab" data-bs-target="#berkas{{ $siswa->id }}" type="button">Cek Berkas Upload</button>
                                                    </li>
                                                </ul>

                                                <div class="tab-content">
                                                    <div class="tab-pane fade show active" id="data{{ $siswa->id }}">
                                                        <table class="table table-sm table-borderless">
                                                            <tr><td width="30%">NIK</td><td>: {{ $siswa->nik }}</td></tr>
                                                            <tr><td>Tempat, Tgl Lahir</td><td>: {{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir }}</td></tr>
                                                            <tr><td>Agama</td><td>: {{ $siswa->agama }}</td></tr>
                                                            <tr><td>Alamat</td><td>: {{ $siswa->alamat_jalan }}, {{ $siswa->desa_kelurahan }}</td></tr>
                                                            <tr><td>Nilai Rata-rata</td><td>: <strong>{{ $siswa->nilai_rata_rata }}</strong></td></tr>
                                                        </table>
                                                    </div>

                                                    <div class="tab-pane fade" id="ortu{{ $siswa->id }}">
                                                        <table class="table table-sm table-borderless">
                                                            <tr><td width="30%">Nama Ayah</td><td>: {{ $siswa->nama_ayah }} ({{ $siswa->status_ayah }})</td></tr>
                                                            <tr><td>Pekerjaan Ayah</td><td>: {{ $siswa->pekerjaan_ayah }}</td></tr>
                                                            <tr><td>Nama Ibu</td><td>: {{ $siswa->nama_ibu }} ({{ $siswa->status_ibu }})</td></tr>
                                                            <tr><td>Penghasilan</td><td>: {{ $siswa->penghasilan_ortu }}</td></tr>
                                                            <tr><td>No HP Ortu</td><td>: <a href="https://wa.me/62{{ intval($siswa->no_hp_ortu) }}" target="_blank" class="text-success"><i class="bi bi-whatsapp"></i> {{ $siswa->no_hp_ortu }}</a></td></tr>
                                                        </table>
                                                    </div>

                                                    <div class="tab-pane fade" id="berkas{{ $siswa->id }}">
                                                        <div class="alert alert-info py-2"><small>Klik tombol Lihat untuk memeriksa keaslian dokumen.</small></div>
                                                        <div class="row g-3">
                                                            @php 
                                                                $files = [
                                                                    'Kartu Keluarga' => 'file_kk', 
                                                                    'Ijazah/SKL' => 'file_ijazah', 
                                                                    'Akta Lahir' => 'file_akta',
                                                                    'KIP/SKTM' => 'file_sktm',
                                                                    'Prestasi' => 'file_prestasi',
                                                                    'Surat Pernyataan' => 'file_pernyataan'
                                                                ]; 
                                                            @endphp

                                                            @foreach($files as $label => $field)
                                                                <div class="col-md-4">
                                                                    <div class="card h-100 border">
                                                                        <div class="card-body p-2 text-center">
                                                                            <small class="fw-bold d-block mb-2">{{ $label }}</small>
                                                                            @if($siswa->$field)
                                                                                <a href="{{ asset('storage/' . $siswa->$field) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                                                                                    <i class="bi bi-file-earmark-pdf"></i> Lihat
                                                                                </a>
                                                                            @else
                                                                                <span class="badge bg-secondary">Tidak ada</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="modal-footer justify-content-between">
                                                <form action="{{ route('admin.verifikasi.update', $siswa->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status_pendaftaran" value="rejected">
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menolak siswa ini?')">
                                                        <i class="bi bi-x-circle"></i> Tolak / Berkas Salah
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.verifikasi.update', $siswa->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status_pendaftaran" value="verified">
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="bi bi-check-circle"></i> Verifikasi Valid
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">Belum ada data pendaftar masuk.</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection