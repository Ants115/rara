{{-- 
    File ini adalah: resources/views/user/dashboard.blade.php
    File ini akan dipanggil oleh resources/views/dashboard.blade.php
--}}

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">

                {{-- Menampilkan pesan sukses (jika ada) --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Pesan Selamat Datang --}}
                <div class="row">
                    <div class="col-12 text-center">
                        <h2 style="font-weight: 700; color: #0d6efd;">Selamat Datang, {{ auth()->user()->name }}!</h2>
                    </div>
                </div>

                {{-- Notifikasi Verifikasi Email --}}
                @if (!auth()->user()->hasVerifiedEmail())
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert alert-warning d-flex justify-content-between align-items-center" role="alert">
                            <div>
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                Email Anda belum terverifikasi. Silakan verifikasi terlebih dahulu untuk mengakses semua fitur.
                            </div>
                            
                            {{-- PERBAIKAN: Menambahkan id="verify-button" agar script Anda berfungsi --}}
                            <a href="{{ route('verification.notice') }}" class="btn btn-warning btn-sm" id="verify-button">
                                Verifikasi Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Deskripsi Dashboard --}}
                <div class="row mt-3">
                    <div class="col-12">
                        <p class="text-muted">
                            Ini adalah <strong>Dashboard</strong> kamu untuk memantau progress dan status terkait PPDB. Silakan gunakan menu di samping untuk mengakses fitur-fitur seperti pendaftaran, pengumuman, dan lainnya.
                        </p>
                    </div>
                </div>

                {{-- Konten Kartu (dari kode Anda, sudah diperbaiki dengan tautan) --}}
                <div class="row mt-4">

                    {{-- KARTU 1: PENDAFTARAN (Link ke Biodata) --}}
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('user.biodata') }}" class="text-decoration-none">
                            <div class="card border-info h-100 shadow-sm">
                                <div class="card-body">
                                    <i class="bi bi-person-lines-fill fs-2 text-info"></i>
                                    <h5 class="card-title mt-2">Pendaftaran</h5>
                                    <p class="card-text">Cek dan lengkapi data pendaftaran kamu di sini.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- KARTU 2: PROGRESS (Link ke Status Seleksi) --}}
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('user.status') }}" class="text-decoration-none">
                            <div class="card border-success h-100 shadow-sm">
                                <div class="card-body">
                                    <i class="bi bi-bar-chart-line-fill fs-2 text-success"></i>
                                    <h5 class="card-title mt-2">Progress</h5>
                                    <p class="card-text">Pantau status dan tahapan seleksi PPDB.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- KARTU 3: PENGUMUMAN (Belum ada rute) --}}
                    <div class="col-md-4 mb-3">
                        {{-- TODO: Ganti '#' dengan rute pengumuman jika sudah ada, misal: route('user.pengumuman') --}}
                        <a href="#" class="text-decoration-none">
                            <div class="card border-warning h-100 shadow-sm">
                                <div class="card-body">
                                    <i class="bi bi-megaphone-fill fs-2 text-warning"></i>
                                    <h5 class="card-title mt-2">Pengumuman</h5>
                                    <p class="card-text">Lihat pengumuman terbaru terkait PPDB.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Tombol Lihat Profil --}}
                <a href="{{ route('myprofile') }}" class="btn btn-primary mt-4 px-4">
                    Lihat Profil Saya
                </a>

                {{-- CSS Tambahan (Opsional) untuk membuat kartu memiliki efek hover --}}
                <style>
                    .card:hover {
                        transform: translateY(-5px);
                        transition: all 0.2s ease-in-out;
                        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
                    }
                </style>

            </div> {{-- Penutup untuk card-body --}}
        </div> {{-- Penutup untuk card --}}
    </div> {{-- Penutup untuk col-12 --}}
</div> {{-- Penutup untuk row --}}

{{-- Script Anda untuk tombol verifikasi --}}
<script>
    // Script to handle the verification button click state
    const verifyButton = document.getElementById('verify-button');

    if (verifyButton) {
        verifyButton.addEventListener('click', function() {
            // Disable the button and show processing text
            this.classList.add('disabled');
            this.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Processing...
            `;
        });
    }
</script>