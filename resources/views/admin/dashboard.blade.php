<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-2 f-w-400 text-muted">Total Pendaftar (Keseluruhan)</h6>
                <h4 class="mb-3">{{ $totalPendaftar ?? '850' }} <span
                        class="badge bg-light-primary border border-primary">
                        <i class="ti ti-user-plus"></i> H-7</span>
                </h4>
                <p class="mb-0 text-muted text-sm">Pendaftar sejak pendaftaran dibuka</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-2 f-w-400 text-muted">Berkas Menunggu Verifikasi</h6>
                <h4 class="mb-3">{{ $menungguVerifikasi ?? '15' }} <span
                        class="badge bg-light-warning border border-warning">
                        <i class="ti ti-alert-triangle"></i> Urgent</span>
                </h4>
                <p class="mb-0 text-muted text-sm">Segera cek di menu Verifikasi Berkas</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-2 f-w-400 text-muted">Kuota Tersisa</h6>
                <h4 class="mb-3">{{ $kuotaTersisa ?? '350' }} <span
                        class="badge bg-light-success border border-success">
                        <i class="ti ti-tag"></i> Dari 1200</span>
                </h4>
                <p class="mb-0 text-muted text-sm">Berdasarkan total kuota semua jurusan</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-2 f-w-400 text-muted">Pendaftar Diterima</h6>
                <h4 class="mb-3">{{ $pendaftarDiterima ?? '500' }} <span
                        class="badge bg-light-danger border border-danger">
                        <i class="ti ti-check"></i> Lolos Seleksi</span>
                </h4>
                <p class="mb-0 text-muted text-sm">Status kelulusan sudah diumumkan</p>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-xl-8">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Tren Pendaftaran Harian</h5> 
            <ul class="nav nav-pills justify-content-end mb-0" id="chart-tab-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="chart-tab-home-tab" data-bs-toggle="pill"
                        data-bs-target="#chart-tab-home" type="button" role="tab" aria-controls="chart-tab-home"
                        aria-selected="true">Bulan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="chart-tab-profile-tab" data-bs-toggle="pill"
                        data-bs-target="#chart-tab-profile" type="button" role="tab"
                        aria-controls="chart-tab-profile" aria-selected="false">Minggu</button>
                </li>
            </ul>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="tab-content" id="chart-tab-tabContent">
                    <div class="tab-pane" id="chart-tab-home" role="tabpanel" aria-labelledby="chart-tab-home-tab"
                        tabindex="0">
                        <div id="visitor-chart-1"></div>
                    </div>
                    <div class="tab-pane show active" id="chart-tab-profile" role="tabpanel"
                        aria-labelledby="chart-tab-profile-tab" tabindex="0">
                        <div id="visitor-chart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-12 col-xl-4">
        <h5 class="mb-3">Ringkasan Status Pembayaran</h5> 
        <div class="card">
            <div class="card-body">
                <h6 class="mb-2 f-w-400 text-muted">Total Pembayaran Terkonfirmasi</h6>
                <h3 class="mb-3">Rp {{ $totalPembayaran ?? '15.000.000' }}</h3> 
                <div id="income-overview-chart"></div>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-xl-8">
        <h5 class="mb-3">Pendaftar Terbaru (Menunggu Verifikasi)</h5> 
        <div class="card tbl-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless mb-0">
                        <thead>
                            <tr>
                                <th>NOMOR REG.</th>
                                <th>NAMA SISWA</th>
                                <th>JURUSAN PILIHAN</th>
                                <th>STATUS BERKAS</th>
                                <th class="text-end">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><a href="#" class="text-muted">REG2025001</a></td>
                                <td>Budi Santoso</td>
                                <td>Teknik Komputer & Jaringan</td>
                                <td><span class="d-flex align-items-center gap-2"><i
                                            class="fas fa-circle text-warning f-10 m-r-5"></i>Menunggu Verifikasi</span>
                                </td>
                                <td class="text-end"><a href="#" class="badge bg-primary">Cek Berkas</a></td>
                            </tr>
                            <tr>
                                <td><a href="#" class="text-muted">REG2025002</a></td>
                                <td>Rina Wulansari</td>
                                <td>Akuntansi Keuangan Lembaga</td>
                                <td><span class="d-flex align-items-center gap-2"><i
                                            class="fas fa-circle text-success f-10 m-r-5"></i>Terverifikasi</span>
                                </td>
                                <td class="text-end"><a href="#" class="badge bg-secondary">Lihat</a></td>
                            </tr>
                            <tr>
                                <td><a href="#" class="text-muted">REG2025003</a></td>
                                <td>Siti Aminah</td>
                                <td>Desain Komunikasi Visual</td>
                                <td><span class="d-flex align-items-center gap-2"><i
                                            class="fas fa-circle text-danger f-10 m-r-5"></i>Tolak (Kurang Data)</span>
                                </td>
                                <td class="text-end"><a href="#" class="badge bg-danger">Edit Status</a></td>
                            </tr>
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-12 col-xl-4">
        <h5 class="mb-3">Ringkasan Kuota Jurusan</h5>
        <div class="card">
            <div class="list-group list-group-flush">
                <a href="#"
                    class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">Teknik Komputer & Jaringan (TKJ)<span class="h5 mb-0 text-success">90/120</span></a>
                <a href="#"
                    class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">Akuntansi Keuangan Lembaga (AKL)<span class="h5 mb-0 text-primary">110/150</span></a>
                <a href="#"
                    class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">Desain Komunikasi Visual (DKV)<span class="h5 mb-0 text-danger">50/80</span></a>
            </div>
            <div class="card-body px-2">
                <div id="analytics-report-chart"></div>
            </div>
        </div>
    </div>
    
    </div>