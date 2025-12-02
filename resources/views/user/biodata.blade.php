@extends('layouts.dashboard')

@section('title', 'Isi Biodata Siswa')

@section('content')

    <div class="pc-content">

        @if ($is_verified_user)
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Isi Biodata</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">Formulir Pendaftaran Siswa Baru</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Berhasil!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Perhatian!</strong> Ada data yang belum lengkap atau salah.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('user.biodata.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf 

                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <h5 class="text-white mb-0">1. Identitas Calon Siswa</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">NISN <span class="text-danger">*</span></label>
                                        <input type="number" name="nisn" class="form-control" value="{{ old('nisn', $biodata->nisn ?? '') }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">NIK (Siswa) <span class="text-danger">*</span></label>
                                        <input type="number" name="nik" class="form-control" value="{{ old('nik', $biodata->nik ?? '') }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">No. KK <span class="text-danger">*</span></label>
                                        <input type="number" name="no_kk" class="form-control" value="{{ old('no_kk', $biodata->no_kk ?? '') }}" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $biodata->nama_lengkap ?? Auth::user()->name) }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                        <select name="jenis_kelamin" class="form-select" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="L" {{ (old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'L') ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="P" {{ (old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'P') ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $biodata->tempat_lahir ?? '') }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $biodata->tanggal_lahir ?? '') }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Agama <span class="text-danger">*</span></label>
                                        <select name="agama" class="form-select" required>
                                            <option value="">-- Pilih Agama --</option>
                                            @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu'] as $agama)
                                                <option value="{{ $agama }}" {{ (old('agama', $biodata->agama ?? '') == $agama) ? 'selected' : '' }}>{{ $agama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row bg-light p-2 mb-3 rounded mx-1">
                                    <div class="col-md-3 mb-2">
                                        <label class="small fw-bold">Anak Ke-</label>
                                        <input type="number" name="anak_ke" class="form-control form-control-sm" placeholder="1" value="{{ old('anak_ke', $biodata->anak_ke ?? '') }}" required>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small fw-bold">Jml Saudara</label>
                                        <input type="number" name="jumlah_saudara" class="form-control form-control-sm" placeholder="2" value="{{ old('jumlah_saudara', $biodata->jumlah_saudara ?? '') }}" required>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small fw-bold">Tinggi (cm)</label>
                                        <input type="number" name="tinggi_badan" class="form-control form-control-sm" placeholder="165" value="{{ old('tinggi_badan', $biodata->tinggi_badan ?? '') }}">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small fw-bold">Berat (kg)</label>
                                        <input type="number" name="berat_badan" class="form-control form-control-sm" placeholder="50" value="{{ old('berat_badan', $biodata->berat_badan ?? '') }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Jenis Tinggal</label>
                                        <select name="jenis_tinggal" class="form-select" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="Bersama Orang Tua" {{ (old('jenis_tinggal', $biodata->jenis_tinggal ?? '') == 'Bersama Orang Tua') ? 'selected' : '' }}>Bersama Orang Tua</option>
                                            <option value="Wali" {{ (old('jenis_tinggal', $biodata->jenis_tinggal ?? '') == 'Wali') ? 'selected' : '' }}>Bersama Wali</option>
                                            <option value="Kost" {{ (old('jenis_tinggal', $biodata->jenis_tinggal ?? '') == 'Kost') ? 'selected' : '' }}>Kost</option>
                                            <option value="Asrama" {{ (old('jenis_tinggal', $biodata->jenis_tinggal ?? '') == 'Asrama') ? 'selected' : '' }}>Asrama</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">No. HP Siswa</label>
                                        <input type="number" name="no_hp_siswa" class="form-control" value="{{ old('no_hp_siswa', $biodata->no_hp_siswa ?? '') }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Email Siswa</label>
                                        <input type="email" name="email_siswa" class="form-control" value="{{ old('email_siswa', $biodata->email_siswa ?? Auth::user()->email) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header">
                                <h5>2. Alamat Tempat Tinggal</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label class="form-label">Alamat Jalan / Gang / Dusun <span class="text-danger">*</span></label>
                                    <textarea name="alamat_jalan" class="form-control" rows="2" placeholder="Contoh: Jl. Merpati No. 10, Dusun Krajan" required>{{ old('alamat_jalan', $biodata->alamat_jalan ?? '') }}</textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">RT / RW <span class="text-danger">*</span></label>
                                        <input type="text" name="rt_rw" class="form-control" value="{{ old('rt_rw', $biodata->rt_rw ?? '') }}" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Desa / Kelurahan <span class="text-danger">*</span></label>
                                        <input type="text" name="desa_kelurahan" class="form-control" value="{{ old('desa_kelurahan', $biodata->desa_kelurahan ?? '') }}" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                        <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan', $biodata->kecamatan ?? '') }}" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Kabupaten / Kota <span class="text-danger">*</span></label>
                                        <input type="text" name="kabupaten_kota" class="form-control" value="{{ old('kabupaten_kota', $biodata->kabupaten_kota ?? '') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header">
                                <h5>3. Data Sekolah Asal & Pilihan Jurusan</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Asal Sekolah <span class="text-danger">*</span></label>
                                        <input type="text" name="asal_sekolah" class="form-control" placeholder="SMP/Mts..." value="{{ old('asal_sekolah', $biodata->asal_sekolah ?? '') }}" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Tahun Lulus <span class="text-danger">*</span></label>
                                        <input type="number" name="tahun_lulus" class="form-control" value="{{ old('tahun_lulus', $biodata->tahun_lulus ?? '') }}" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Nilai Rata-rata</label>
                                        <input type="number" step="0.01" name="nilai_rata_rata" class="form-control" value="{{ old('nilai_rata_rata', $biodata->nilai_rata_rata ?? '') }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">No. Ijazah / SKL</label>
                                        <input type="text" name="no_ijazah" class="form-control" value="{{ old('no_ijazah', $biodata->no_ijazah ?? '') }}">
                                    </div>
                                    <div class="card mb-3">
    <div class="card-header">
        <h5>3. Data Sekolah Asal & Pilihan Jurusan</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Asal Sekolah <span class="text-danger">*</span></label>
                <input type="text" name="asal_sekolah" class="form-control" placeholder="SMP/Mts..." value="{{ old('asal_sekolah', $biodata->asal_sekolah ?? '') }}" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tahun Lulus <span class="text-danger">*</span></label>
                <input type="number" name="tahun_lulus" class="form-control" value="{{ old('tahun_lulus', $biodata->tahun_lulus ?? '') }}" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Nilai Rata-rata</label>
                <input type="number" step="0.01" name="nilai_rata_rata" class="form-control" value="{{ old('nilai_rata_rata', $biodata->nilai_rata_rata ?? '') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">No. Ijazah / SKL</label>
                <input type="text" name="no_ijazah" class="form-control" value="{{ old('no_ijazah', $biodata->no_ijazah ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Pilihan Jurusan <span class="text-danger">*</span></label>
                
                <select name="pilihan_jurusan" class="form-select" required>
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->kode }}" 
                            {{ (old('pilihan_jurusan', $biodata->pilihan_jurusan ?? '') == $jurusan->kode) ? 'selected' : '' }}>
                            {{ $jurusan->nama_jurusan }} (Sisa Kuota: {{ $jurusan->kuota }})
                        </option>
                    @endforeach
                </select>
                </div>
        </div>
    </div>
</div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header">
                                <h5>4. Data Orang Tua / Wali</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 border-end">
                                        <h6 class="text-primary fw-bold">Data Ayah</h6>
                                        <div class="mb-2">
                                            <label>Status Ayah</label>
                                            <select name="status_ayah" class="form-select" onchange="toggleInput('ayah', this.value)">
                                                <option value="Hidup" {{ (old('status_ayah', $biodata->status_ayah ?? '') == 'Hidup') ? 'selected' : '' }}>Hidup</option>
                                                <option value="Meninggal" {{ (old('status_ayah', $biodata->status_ayah ?? '') == 'Meninggal') ? 'selected' : '' }}>Meninggal</option>
                                                <option value="Cerai" {{ (old('status_ayah', $biodata->status_ayah ?? '') == 'Cerai') ? 'selected' : '' }}>Bercerai</option>
                                            </select>
                                        </div>
                                        <div class="mb-2"><label>Nama Ayah</label><input type="text" name="nama_ayah" id="nama_ayah" class="form-control" value="{{ old('nama_ayah', $biodata->nama_ayah ?? '') }}"></div>
                                        <div class="mb-2">
                                            <label>Pendidikan Terakhir</label>
                                            <select name="pendidikan_ayah" id="pendidikan_ayah" class="form-select">
                                                <option value="">-- Pilih --</option>
                                                @foreach(['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2/S3', 'Tidak Sekolah'] as $p)
                                                    <option value="{{ $p }}" {{ (old('pendidikan_ayah', $biodata->pendidikan_ayah ?? '') == $p) ? 'selected' : '' }}>{{ $p }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-2"><label>Pekerjaan</label><input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" class="form-control" value="{{ old('pekerjaan_ayah', $biodata->pekerjaan_ayah ?? '') }}"></div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <h6 class="text-primary fw-bold">Data Ibu</h6>
                                        <div class="mb-2">
                                            <label>Status Ibu</label>
                                            <select name="status_ibu" class="form-select" onchange="toggleInput('ibu', this.value)">
                                                <option value="Hidup" {{ (old('status_ibu', $biodata->status_ibu ?? '') == 'Hidup') ? 'selected' : '' }}>Hidup</option>
                                                <option value="Meninggal" {{ (old('status_ibu', $biodata->status_ibu ?? '') == 'Meninggal') ? 'selected' : '' }}>Meninggal</option>
                                                <option value="Cerai" {{ (old('status_ibu', $biodata->status_ibu ?? '') == 'Cerai') ? 'selected' : '' }}>Bercerai</option>
                                            </select>
                                        </div>
                                        <div class="mb-2"><label>Nama Ibu</label><input type="text" name="nama_ibu" id="nama_ibu" class="form-control" value="{{ old('nama_ibu', $biodata->nama_ibu ?? '') }}"></div>
                                        <div class="mb-2">
                                            <label>Pendidikan Terakhir</label>
                                            <select name="pendidikan_ibu" id="pendidikan_ibu" class="form-select">
                                                <option value="">-- Pilih --</option>
                                                @foreach(['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2/S3', 'Tidak Sekolah'] as $p)
                                                    <option value="{{ $p }}" {{ (old('pendidikan_ibu', $biodata->pendidikan_ibu ?? '') == $p) ? 'selected' : '' }}>{{ $p }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-2"><label>Pekerjaan</label><input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" class="form-control" value="{{ old('pekerjaan_ibu', $biodata->pekerjaan_ibu ?? '') }}"></div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">No. HP Orang Tua</label>
                                        <input type="number" name="no_hp_ortu" class="form-control" value="{{ old('no_hp_ortu', $biodata->no_hp_ortu ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penghasilan Orang Tua</label>
                                        <select name="penghasilan_ortu" class="form-select">
                                            <option value="">-- Pilih --</option>
                                            @foreach(['Kurang dari 1 Juta', '1 - 3 Juta', '3 - 5 Juta', 'Lebih dari 5 Juta'] as $gaji)
                                                <option value="{{ $gaji }}" {{ (old('penghasilan_ortu', $biodata->penghasilan_ortu ?? '') == $gaji) ? 'selected' : '' }}>{{ $gaji }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3 border-warning">
                            <div class="card-header bg-warning-subtle text-dark">
                                <h5 class="mb-0">Data Wali (Diisi jika tidak tinggal dengan Orang Tua)</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3"><label>Nama Wali</label><input type="text" name="nama_wali" class="form-control" value="{{ old('nama_wali', $biodata->nama_wali ?? '') }}"></div>
                                    <div class="col-md-6 mb-3"><label>Hubungan</label><input type="text" name="hubungan_wali" class="form-control" placeholder="Paman/Kakek/Kakak" value="{{ old('hubungan_wali', $biodata->hubungan_wali ?? '') }}"></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3"><label>Pekerjaan Wali</label><input type="text" name="pekerjaan_wali" class="form-control" value="{{ old('pekerjaan_wali', $biodata->pekerjaan_wali ?? '') }}"></div>
                                    <div class="col-md-6 mb-3"><label>No. HP Wali</label><input type="number" name="no_hp_wali" class="form-control" value="{{ old('no_hp_wali', $biodata->no_hp_wali ?? '') }}"></div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header bg-dark text-white">
                                <h5 class="text-white mb-0">5. Upload Dokumen</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info py-2"><small>Format: JPG/PNG/PDF (Max 2MB). Pastikan jelas terbaca.</small></div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="fw-bold">1. Pas Foto Siswa <span class="text-danger">*</span></label>
                                        <input type="file" name="foto_siswa" class="form-control">
                                        @if(isset($biodata->foto_siswa)) <small class="text-success fw-bold">Sudah ada file</small> @endif
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="fw-bold">2. Scan KK <span class="text-danger">*</span></label>
                                        <input type="file" name="file_kk" class="form-control">
                                        @if(isset($biodata->file_kk)) <small class="text-success fw-bold">Sudah ada file</small> @endif
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="fw-bold">3. Scan Ijazah/SKL <span class="text-danger">*</span></label>
                                        <input type="file" name="file_ijazah" class="form-control">
                                        @if(isset($biodata->file_ijazah)) <small class="text-success fw-bold">Sudah ada file</small> @endif
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="fw-bold">4. Scan Akta Kelahiran <span class="text-danger">*</span></label>
                                        <input type="file" name="file_akta" class="form-control">
                                        @if(isset($biodata->file_akta)) <small class="text-success fw-bold">Sudah ada file</small> @endif
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="fw-bold text-primary">5. Scan KIP/PKH/SKTM (Jika Ada)</label>
                                        <input type="file" name="file_sktm" class="form-control">
                                        <small class="text-muted d-block" style="font-size: 0.75rem">Wajib bagi jalur Afirmasi</small>
                                        @if(isset($biodata->file_sktm)) <small class="text-success fw-bold">Sudah ada file</small> @endif
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="fw-bold text-primary">6. Piagam Prestasi (Jika Ada)</label>
                                        <input type="file" name="file_prestasi" class="form-control">
                                        <small class="text-muted d-block" style="font-size: 0.75rem">Sertifikat Juara Kab/Prov</small>
                                        @if(isset($biodata->file_prestasi)) <small class="text-success fw-bold">Sudah ada file</small> @endif
                                    </div>

                                    <div class="col-12 mt-2">
                                        <div class="p-3 border rounded bg-light">
                                            <label class="fw-bold">7. Surat Pernyataan Kebenaran Data <span class="text-danger">*</span></label>
                                            <div class="d-flex gap-2">
                                                <a href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download"></i> Download Format</a>
                                                <input type="file" name="file_pernyataan" class="form-control">
                                            </div>
                                            <small class="text-muted">Download format, isi, tandatangani materai, lalu upload.</small>
                                            @if(isset($biodata->file_pernyataan)) <div class="text-success fw-bold mt-1">Sudah ada file</div> @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-5">
                            <button type="submit" class="btn btn-primary btn-lg p-3">
                                <i class="bi bi-save me-2"></i> SIMPAN SEMUA DATA
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        @else
            @include('component.verif-content')
        @endif

    </div>

    <script>
    function toggleInput(role, status) {
        let inputs = ['nama_', 'pekerjaan_', 'pendidikan_'];
        let isDisable = (status === 'Meninggal' || status === 'Tidak Diketahui');
        
        inputs.forEach(field => {
            let el = document.getElementById(field + role);
            if(el) {
                el.disabled = isDisable;
                if(isDisable) el.value = '-'; 
                else if(el.value === '-') el.value = '';
            }
        });
    }
    // Cek status saat loading
    document.addEventListener("DOMContentLoaded", function() {
        let statusAyah = document.querySelector('select[name="status_ayah"]').value;
        let statusIbu = document.querySelector('select[name="status_ibu"]').value;
        if(statusAyah) toggleInput('ayah', statusAyah);
        if(statusIbu) toggleInput('ibu', statusIbu);
    });
    </script>

@endsection