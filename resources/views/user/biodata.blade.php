@extends('layouts.dashboard')

@section('title', 'Isi Biodata Siswa')

@section('content')
<div class="pc-content">
    <div class="row">
        <div class="col-12 mb-3">
            <h3>Formulir Pendaftaran Siswa Baru</h3>
        </div>

        {{-- Alert sukses / error flash --}}
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Detail error validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Perhatian!</strong> Ada data yang belum lengkap atau salah.
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Data Calon Siswa</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.biodata.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- 1. Identitas Siswa --}}
                        <h5 class="mb-3">1. Identitas Calon Siswa</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">NISN *</label>
                                <input type="text" name="nisn" class="form-control"
                                    value="{{ old('nisn', $biodata->nisn ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">NIK (Siswa) *</label>
                                <input type="text" name="nik" class="form-control"
                                    value="{{ old('nik', $biodata->nik ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">No. KK *</label>
                                <input type="text" name="no_kk" class="form-control"
                                    value="{{ old('no_kk', $biodata->no_kk ?? '') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap *</label>
                                <input type="text" name="nama_lengkap" class="form-control"
                                    value="{{ old('nama_lengkap', $biodata->nama_lengkap ?? Auth::user()->name) }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tempat Lahir *</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    value="{{ old('tempat_lahir', $biodata->tempat_lahir ?? '') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Lahir *</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir', $biodata->tanggal_lahir ?? '') }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Jenis Kelamin *</label>
                                <select name="jenis_kelamin" class="form-control">
                                    <option value="">-- Pilih --</option>
                                    <option value="L" {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>
                                    <option value="P" {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Agama *</label>
                                <select name="agama" class="form-control">
                                    @php
                                        $optAgama = ['Islam','Kristen','Katolik','Hindu','Budha','Konghucu'];
                                        $selectedAgama = old('agama', $biodata->agama ?? '');
                                    @endphp
                                    <option value="">-- Pilih Agama --</option>
                                    @foreach($optAgama as $agm)
                                        <option value="{{ $agm }}" {{ $selectedAgama == $agm ? 'selected' : '' }}>
                                            {{ $agm }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">No. HP Siswa *</label>
                                <input type="text" name="no_hp_siswa" class="form-control"
                                    value="{{ old('no_hp_siswa', $biodata->no_hp_siswa ?? '') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Email Siswa</label>
                                <input type="email" name="email_siswa" class="form-control"
                                    value="{{ old('email_siswa', $biodata->email_siswa ?? Auth::user()->email) }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Jenis Tinggal *</label>
                                <input type="text" name="jenis_tinggal" class="form-control"
                                    value="{{ old('jenis_tinggal', $biodata->jenis_tinggal ?? '') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Anak ke- *</label>
                                <input type="number" name="anak_ke" class="form-control"
                                    value="{{ old('anak_ke', $biodata->anak_ke ?? '') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Jumlah Saudara *</label>
                                <input type="number" name="jumlah_saudara" class="form-control"
                                    value="{{ old('jumlah_saudara', $biodata->jumlah_saudara ?? '') }}">
                            </div>
                            <div class="col-md-1 mb-3">
                                <label class="form-label">Tinggi (cm)</label>
                                <input type="number" name="tinggi_badan" class="form-control"
                                    value="{{ old('tinggi_badan', $biodata->tinggi_badan ?? '') }}">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">Berat (kg)</label>
                                <input type="number" name="berat_badan" class="form-control"
                                    value="{{ old('berat_badan', $biodata->berat_badan ?? '') }}">
                            </div>
                        </div>

                        <hr>

                        {{-- 2. Alamat --}}
                        <h5 class="mb-3">2. Alamat Tempat Tinggal</h5>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Alamat Jalan / Gang / Dusun *</label>
                                <textarea name="alamat_jalan" class="form-control" rows="2">{{ old('alamat_jalan', $biodata->alamat_jalan ?? '') }}</textarea>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">RT / RW *</label>
                                <input type="text" name="rt_rw" class="form-control"
                                    value="{{ old('rt_rw', $biodata->rt_rw ?? '') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Desa / Kelurahan *</label>
                                <input type="text" name="desa_kelurahan" class="form-control"
                                    value="{{ old('desa_kelurahan', $biodata->desa_kelurahan ?? '') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Kecamatan *</label>
                                <input type="text" name="kecamatan" class="form-control"
                                    value="{{ old('kecamatan', $biodata->kecamatan ?? '') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Kabupaten / Kota *</label>
                                <input type="text" name="kabupaten_kota" class="form-control"
                                    value="{{ old('kabupaten_kota', $biodata->kabupaten_kota ?? '') }}">
                            </div>
                        </div>

                        <hr>

                        {{-- 3. Pendidikan & Jurusan --}}
                        <h5 class="mb-3">3. Data Sekolah Asal & Pilihan Jurusan</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Asal Sekolah *</label>
                                <input type="text" name="asal_sekolah" class="form-control"
                                    value="{{ old('asal_sekolah', $biodata->asal_sekolah ?? '') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tahun Lulus *</label>
                                <input type="number" name="tahun_lulus" class="form-control"
                                    value="{{ old('tahun_lulus', $biodata->tahun_lulus ?? '') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Nilai Rata-rata</label>
                                <input type="number" step="0.01" name="nilai_rata_rata" class="form-control"
                                    value="{{ old('nilai_rata_rata', $biodata->nilai_rata_rata ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Ijazah / SKL</label>
                                <input type="text" name="no_ijazah" class="form-control"
                                    value="{{ old('no_ijazah', $biodata->no_ijazah ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pilihan Jurusan *</label>
                                <select name="pilihan_jurusan" class="form-control">
                                    <option value="">-- Pilih Jurusan --</option>
                                    @foreach ($jurusans as $jurusan)
                                        <option value="{{ $jurusan->id }}"
                                            {{ old('pilihan_jurusan', $biodata->pilihan_jurusan ?? '') == $jurusan->id ? 'selected' : '' }}>
                                            {{ $jurusan->nama_jurusan ?? $jurusan->nama ?? 'Jurusan '.$jurusan->id }}
                                            @if(isset($jurusan->sisa_kuota))
                                                (Sisa Kuota: {{ $jurusan->sisa_kuota }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <hr>

                        {{-- 4. Data Orang Tua --}}
                        <h5 class="mb-3">4. Data Orang Tua / Wali</h5>
                        <div class="row">
                            {{-- Ayah --}}
                            <div class="col-md-6">
                                <h6>Data Ayah</h6>
                                <div class="mb-3">
                                    <label class="form-label">Status Ayah *</label>
                                    <input type="text" name="status_ayah" class="form-control"
                                        value="{{ old('status_ayah', $biodata->status_ayah ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Ayah</label>
                                    <input type="text" name="nama_ayah" class="form-control"
                                        value="{{ old('nama_ayah', $biodata->nama_ayah ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pendidikan Terakhir</label>
                                    <input type="text" name="pendidikan_ayah" class="form-control"
                                        value="{{ old('pendidikan_ayah', $biodata->pendidikan_ayah ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" name="pekerjaan_ayah" class="form-control"
                                        value="{{ old('pekerjaan_ayah', $biodata->pekerjaan_ayah ?? '') }}">
                                </div>
                            </div>

                            {{-- Ibu --}}
                            <div class="col-md-6">
                                <h6>Data Ibu</h6>
                                <div class="mb-3">
                                    <label class="form-label">Status Ibu *</label>
                                    <input type="text" name="status_ibu" class="form-control"
                                        value="{{ old('status_ibu', $biodata->status_ibu ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Ibu</label>
                                    <input type="text" name="nama_ibu" class="form-control"
                                        value="{{ old('nama_ibu', $biodata->nama_ibu ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pendidikan Terakhir</label>
                                    <input type="text" name="pendidikan_ibu" class="form-control"
                                        value="{{ old('pendidikan_ibu', $biodata->pendidikan_ibu ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" name="pekerjaan_ibu" class="form-control"
                                        value="{{ old('pekerjaan_ibu', $biodata->pekerjaan_ibu ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Penghasilan Orang Tua</label>
                                <input type="text" name="penghasilan_ortu" class="form-control"
                                    value="{{ old('penghasilan_ortu', $biodata->penghasilan_ortu ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. HP Orang Tua</label>
                                <input type="text" name="no_hp_ortu" class="form-control"
                                    value="{{ old('no_hp_ortu', $biodata->no_hp_ortu ?? '') }}">
                            </div>
                        </div>

                        <div class="alert alert-warning mt-3">
                            Data wali diisi jika tidak tinggal dengan orang tua.
                        </div>

                        {{-- Wali --}}
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nama Wali</label>
                                <input type="text" name="nama_wali" class="form-control"
                                    value="{{ old('nama_wali', $biodata->nama_wali ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Hubungan Wali</label>
                                <input type="text" name="hubungan_wali" class="form-control"
                                    value="{{ old('hubungan_wali', $biodata->hubungan_wali ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pekerjaan Wali</label>
                                <input type="text" name="pekerjaan_wali" class="form-control"
                                    value="{{ old('pekerjaan_wali', $biodata->pekerjaan_wali ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">No. HP Wali</label>
                                <input type="text" name="no_hp_wali" class="form-control"
                                    value="{{ old('no_hp_wali', $biodata->no_hp_wali ?? '') }}">
                            </div>
                        </div>

                        <hr>

                        {{-- 5. Upload Berkas --}}
                        <h5 class="mb-3">5. Upload Berkas</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Foto Siswa</label>
                                <input type="file" name="foto_siswa" class="form-control">
                                @if ($biodata && $biodata->foto_siswa)
                                    <small class="text-muted">File saat ini: {{ $biodata->foto_siswa }}</small>
                                @endif
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kartu Keluarga</label>
                                <input type="file" name="file_kk" class="form-control">
                                @if ($biodata && $biodata->file_kk)
                                    <small class="text-muted">File saat ini: {{ $biodata->file_kk }}</small>
                                @endif
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Ijazah / SKL</label>
                                <input type="file" name="file_ijazah" class="form-control">
                                @if ($biodata && $biodata->file_ijazah)
                                    <small class="text-muted">File saat ini: {{ $biodata->file_ijazah }}</small>
                                @endif
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Akta Kelahiran</label>
                                <input type="file" name="file_akta" class="form-control">
                                @if ($biodata && $biodata->file_akta)
                                    <small class="text-muted">File saat ini: {{ $biodata->file_akta }}</small>
                                @endif
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">SKTM (jika ada)</label>
                                <input type="file" name="file_sktm" class="form-control">
                                @if ($biodata && $biodata->file_sktm)
                                    <small class="text-muted">File saat ini: {{ $biodata->file_sktm }}</small>
                                @endif
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Sertifikat Prestasi (jika ada)</label>
                                <input type="file" name="file_prestasi" class="form-control">
                                @if ($biodata && $biodata->file_prestasi)
                                    <small class="text-muted">File saat ini: {{ $biodata->file_prestasi }}</small>
                                @endif
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Surat Pernyataan (jika ada)</label>
                                <input type="file" name="file_pernyataan" class="form-control">
                                @if ($biodata && $biodata->file_pernyataan)
                                    <small class="text-muted">File saat ini: {{ $biodata->file_pernyataan }}</small>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary">
                                Simpan Biodata
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
