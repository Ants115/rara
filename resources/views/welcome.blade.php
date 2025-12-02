@extends('layouts.landing')

@section('title', 'Selamat Datang di Sekolah Sejahtera')


@section('content')
    <header id="home" class="d-flex align-items-center"
        style="position: relative; min-height: 100dvh; background: url('{{ asset('assets/images/my/background.jpeg') }}') no-repeat center center; background-size: cover;">
        <div
            style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0.1));">
        </div>

        <div class="container mt-5 pt-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8 text-center">
                    <h1 class="mt-sm-3 text-white mb-4 f-w-600 wow fadeInUp" data-wow-delay="0.2s" style="font-size: 3.5rem;">
                        Selamat Datang di
                        <br>
                        <span class="text-primary">Sekolah Sejahtera </span>
                    </h1>
                    <h5 class="mb-4 text-white opacity-75 wow fadeInUp" data-wow-delay="0.4s" style="font-size: 1.25rem;">
                        Temukan potensi terbaik Anda di lingkungan belajar yang inspiratif dan modern.
                        <br class="d-none d-md-block">
                        Pendaftaran siswa baru tahun ajaran ini telah dibuka.
                    </h5>
                    <div class="my-5 wow fadeInUp" data-wow-delay="0.6s">
                        <a href="{{ route('register') }}"
                            class="btn btn-primary btn-lg d-inline-flex align-items-center me-2" target="_blank">Registrasi
                            Online <i class="ti ti-arrow-right ms-2"></i></a>
                        <a href="#alur" class="btn btn-outline-light btn-lg me-2">Lihat Prosedur</a>
                    </div>
                </div>
            </div>
        </div>
        </header>
    <section class="bg-white">
        <div class="container title">
            <div class="row justify-content-center text-center wow fadeInUp" data-wow-delay="0.2s">
                <div class="col-md-10 col-xl-6">
                    <h5 class="text-primary mb-0">Sambutan Hangat</h5>
                    <h2 class="my-3">Dari Kepala Sekolah Sejahtera</h2>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-4 col-md-6 text-center wow fadeInUp" data-wow-delay="0.4s">
                    <img src="{{ asset('assets/images/my/guru.jpg') }}"
                        alt="Foto Kepala Sekolah Sejahtera" class="img-fluid rounded-circle mb-3"
                        style="width: 200px; height: 200px; object-fit: initial; border: 5px solid var(--bs-primary);">
                    
                    <h5 class="mb-0">Tri, S.Pd., M.M.</h5>
                    <p class="text-muted">Kepala Sekolah</p>
                </div>
                <div class="col-lg-8 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
                    <p class="lead f-w-500">"Selamat datang di portal PPDB Sekolah Sejahtera, tempat di mana generasi penerus bangsa dibentuk."</p>
                    <p class="text-muted">Kami berkomitmen untuk tidak hanya memberikan pendidikan akademik yang unggul, tetapi juga membangun karakter, kreativitas, dan keterampilan yang relevan dengan zaman. Di Sekolah Sejahtera, setiap siswa adalah bintang yang siap kami bantu untuk bersinar.</p>
                    <p class="text-muted">Kami mengundang Anda untuk bergabung dengan keluarga besar kami dan memulai perjalanan pendidikan yang transformatif. Mari wujudkan masa depan gemilang bersama kami.</p>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container title">
            <div class="row justify-content-center text-center wow fadeInUp" data-wow-delay="0.2s">
                <div class="col-md-10 col-xl-6">
                    <h5 class="text-primary mb-0">Pendidikan Terbaik</h5>
                    <h2 class="my-3">Mengapa Memilih Sekolah Kami?</h2>
                    <p class="mb-0">Kami berkomitmen untuk menyediakan lingkungan belajar yang inspiratif dengan kurikulum
                        terbaik untuk masa depan cerah putra-putri Anda.</p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-sm-6 col-lg-4">
                    <div class="card wow fadeInUp" data-wow-delay="0.4s">
                        <div class="card-body">
                            <img src="../assets/images/landing/img-feature1.svg"
                                alt="Ruang kelas modern dengan proyektor dan kursi ergonomis" class="img-fluid">
                            <h5 class="my-3">Fasilitas Modern</h5>
                            <p class="mb-0 text-muted">Lingkungan belajar nyaman dengan fasilitas terkini, dari lab,
                                perpustakaan, hingga sarana olahraga lengkap.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card wow fadeInUp" data-wow-delay="0.6s">
                        <div class="card-body">
                            <img src="../assets/images/landing/img-feature2.svg"
                                alt="Guru sedang mengajar di depan kelas menggunakan papan tulis interaktif"
                                class="img-fluid">
                            <h5 class="my-3">Kurikulum Unggulan</h5>
                            <p class="mb-0 text-muted">Kurikulum dirancang untuk mengembangkan potensi akademik dan
                                non-akademik siswa secara seimbang.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card wow fadeInUp" data-wow-delay="0.8s">
                        <div class="card-body">
                            <img src="../assets/images/landing/img-feature3.svg"
                                alt="Sekelompok guru yang ramah dan profesional berdiskusi di ruang guru" class="img-fluid">
                            <h5 class="my-3">Pendidik Profesional</h5>
                            <p class="mb-0 text-muted">Didukung oleh guru berpengalaman dan berdedikasi dalam membimbing
                                siswa menjadi pribadi cerdas dan berkarakter.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-white"> 
        <div class="container">
            <div class="row justify-content-center g-4">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <i class="ti ti-eye f-36 text-primary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="mb-0">Visi Kami</h4>
                                </div>
                            </div>
                            <p class="text-muted">"Menjadi lembaga pendidikan terdepan yang menghasilkan lulusan cerdas, berkarakter, inovatif, dan siap bersaing di tingkat global."</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <i class="ti ti-target-arrow f-36 text-primary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="mb-0">Misi Kami</h4>
                                </div>
                            </div>
                            <ul class="list-unstyled text-muted">
                                <li class="d-flex"><i class="ti ti-check me-2 mt-1 text-primary"></i>Menyelenggarakan pendidikan berkualitas yang terintegrasi...</li>
                                <li class="d-flex"><i class="ti ti-check me-2 mt-1 text-primary"></i>Mengembangkan potensi akademik dan non-akademik siswa...</li>
                                <li class="d-flex"><i class="ti ti-check me-2 mt-1 text-primary"></i>Membina karakter siswa yang berakhlak mulia...</li>
                                <li class="d-flex"><i class="ti ti-check me-2 mt-1 text-primary"></i>Menjalin kemitraan strategis dengan industri...</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-0" id="alur">
        <div class="container title">
            <div class="row justify-content-center text-center wow fadeInUp" data-wow-delay="0.2s">
                <div class="col-md-10 col-xl-6">
                    <h5 class="text-primary mb-0">Proses Cepat & Mudah</h5>
                    <h2 class="my-3">Alur Pendaftaran</h2>
                    <p class="mb-0">Ikuti 4 langkah mudah untuk menjadi bagian dari keluarga besar Sekolah Sejahtera.
                    </p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-sm-6 col-lg-3">
                    <div class="card wow fadeInUp" data-wow-delay="0.4s">
                        <div class="card-body text-center">
                            <i class="ti ti-user-plus f-36 text-primary"></i>
                            <h5 class="my-3">1. Buat Akun</h5>
                            <p class="mb-0 text-muted">Daftarkan diri Anda dengan mengisi email dan password untuk membuat
                                akun.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card wow fadeInUp" data-wow-delay="0.6s">
                        <div class="card-body text-center">
                            <i class="ti ti-file-text f-36 text-primary"></i>
                            <h5 class="my-3">2. Lengkapi Data</h5>
                            <p class="mb-0 text-muted">Login dan lengkapi formulir biodata serta unggah dokumen yang
                                diperlukan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card wow fadeInUp" data-wow-delay="0.8s">
                        <div class="card-body text-center">
                            <i class="ti ti-search f-36 text-primary"></i>
                            <h5 class="my-3">3. Proses Seleksi</h5>
                            <p class="mb-0 text-muted">Tim kami akan melakukan verifikasi dan seleksi terhadap berkas
                                pendaftaran Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card wow fadeInUp" data-wow-delay="1.0s">
                        <div class="card-body text-center">
                            <i class="ti ti-bell f-36 text-primary"></i>
                            <h5 class="my-3">4. Pengumuman</h5>
                            <p class="mb-0 text-muted">Hasil seleksi akan diumumkan secara online melalui akun Anda
                                masing-masing.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-white" id="jurusan">
        <div class="container title">
            <div class="row justify-content-center text-center wow fadeInUp" data-wow-delay="0.2s">
                <div class="col-md-10 col-xl-6">
                    <h5 class="text-primary mb-0">Fokus Pendidikan</h5>
                    <h2 class="my-3">Program Keahlian Unggulan</h2>
                    <p class="mb-0">Kami menawarkan program keahlian yang dirancang khusus untuk memenuhi kebutuhan dunia industri saat ini.</p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row justify-content-center g-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 wow fadeInUp" data-wow-delay="0.4s" style="overflow: hidden;">
                        <img src="{{ asset('assets/images/my/jurusan_tkj.jpg') }}" class="card-img-top"
                            alt="Siswa Teknik Komputer Jaringan" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="my-3">Teknik Komputer & Jaringan (TKJ)</h5>
                            <p class="mb-0 text-muted">Belajar tentang infrastruktur jaringan, keamanan siber, dan administrasi sistem untuk menjadi ahli IT yang handal.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 wow fadeInUp" data-wow-delay="0.6s" style="overflow: hidden;">
                         <img src="{{ asset('assets/images/my/jurusan_akl.jpg') }}" class="card-img-top"
                            alt="Siswa Akuntansi" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="my-3">Akuntansi & Keuangan (AKL)</h5>
                            <p class="mb-0 text-muted">Mempelajari siklus akuntansi, manajemen keuangan, dan perpajakan untuk berkarir di bidang keuangan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 wow fadeInUp" data-wow-delay="0.8s" style="overflow: hidden;">
                         <img src="{{ asset('assets/images/my/jurusan_mm.jpg') }}" class="card-img-top"
                            alt="Siswa Multimedia" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="my-3">Desain Komunikasi Visual (DKV)</h5>
                            <p class="mb-0 text-muted">Mengasah kreativitas dalam desain grafis, animasi, dan produksi video untuk industri kreatif.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container title">
            <div class="row justify-content-center text-center wow fadeInUp" data-wow-delay="0.2s">
                <div class="col-md-10 col-xl-6">
                    <h5 class="text-primary mb-0">Kembangkan Potensi</h5>
                    <h2 class="my-3">Ekstrakurikuler & Kegiatan Siswa</h2>
                    <p class="mb-0">Kami menyediakan beragam kegiatan untuk menyalurkan bakat, minat, dan hobi siswa di luar jam pelajaran.</p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-lg-2 col-md-3 col-6">
                    <div class="card h-100 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="card-body">
                            <i class="ti ti-users f-36 text-primary mb-2"></i>
                            <h6 class="mb-0">OSIS & MPK</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <div class="card h-100 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="card-body">
                            <i class="ti ti-flag f-36 text-primary mb-2"></i>
                            <h6 class="mb-0">Paskibra</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <div class="card h-100 wow fadeInUp" data-wow-delay="0.4s">
                        <div class="card-body">
                            <i class="ti ti-tent f-36 text-primary mb-2"></i>
                            <h6 class="mb-0">Pramuka</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <div class="card h-100 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="card-body">
                            <i class="ti ti-ball-football f-36 text-primary mb-2"></i>
                            <h6 class="mb-0">Futsal & Olahraga</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <div class="card h-100 wow fadeInUp" data-wow-delay="0.6s">
                        <div class="card-body">
                            <i class="ti ti-microphone-2 f-36 text-primary mb-2"></i>
                            <h6 class="mb-0">Seni Musik & Vokal</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <div class="card h-100 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="card-body">
                            <i class="ti ti-device-laptop f-36 text-primary mb-2"></i>
                            <h6 class="mb-0">Klub IT & Robotik</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="cta-block"
        style="position: relative; padding: 120px 0; background: url('{{ asset('assets/images/my/WhatsApp Image 2025-11-19 at 11.55.29.jpeg') }}') no-repeat center center; background-size: cover; background-attachment: fixed;">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0, 0, 0, 0.6);">
        </div>

        <div class="container" style="position: relative; z-index: 2;">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h2 class="text-white mb-4" style="font-size: 2.8rem; font-weight: 600;">Siap Bergabung dengan <span
                            class="text-primary">Sekolah Sejahtera</span></h2>
                    <p class="text-white opacity-75 mb-4 lead">Pendaftaran akan segera ditutup. Jangan lewatkan
                        kesempatan untuk
                        menjadi siswa berprestasi di sekolah kami. Klik tombol di bawah untuk memulai proses pendaftaran.
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Daftar Sekarang <i
                            class="ti ti-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-white">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-lg-4">
                    <div class="card border-0 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <h2 class="m-0 text-primary">1200+</h2>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="mb-2">Total Pendaftar</h4>
                                    <p class="mb-0">Antusiasme tinggi dari calon siswa baru setiap tahunnya.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card border-0 wow fadeInUp" data-wow-delay="0.4s">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <h2 class="m-0 text-primary">350</h2>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="mb-2">Kursi Tersedia</h4>
                                    <p class="mb-0">Kuota terbatas untuk menjaga kualitas proses belajar mengajar.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card border-0 wow fadeInUp" data-wow-delay="0.6s">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <h2 class="m-0 text-primary">40+</h2>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="mb-2">Guru Profesional</h4>
                                    <p class="mb-0">Pendidik berpengalaman dan tersertifikasi di bidangnya.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
        </div>
    </section>
    <section class="pt-0">
        <div class="container title">
            <div class="row justify-content-center text-center wow fadeInUp" data-wow-delay="0.2s">
                <div class="col-md-10 col-xl-6">
                    <h5 class="text-primary mb-0">Testimoni</h5>
                    <h2 class="my-3">Apa Kata Mereka?</h2>
                    <p class="mb-0">Kami bangga dapat memberikan dampak positif. Simak pengalaman para alumni dan orang
                        tua siswa kami.</p>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row cust-slider">
                <div class="col-md-6 col-lg-4">
                    <div class="card wow fadeInRight" data-wow-delay="0.2s">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <img src="../assets/images/user/avatar-1.jpg"
                                        alt="Foto close-up alumni pria tersenyum" class="img-fluid wid-40 rounded-circle">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="mb-1">Lingkungan Belajar Kondusif</h5>
                                    <div class="star f-12 mb-3">
                                        <i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i
                                            class="fas fa-star text-warning"></i><i
                                            class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i>
                                    </div>
                                    <p class="mb-2 text-muted">Sekolah ini memberikan fondasi yang kuat untuk saya
                                        melanjutkan ke perguruan tinggi favorit. Guru-gurunya sangat mendukung.</p>
                                    <h6 class="mb-0">Budi Santoso, Alumni</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card wow fadeInRight" data-wow-delay="0.4s">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <img src="../assets/images/user/avatar-2.jpg"
                                        alt="Foto close-up orang tua siswa wanita tersenyum"
                                        class="img-fluid wid-40 rounded-circle">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="mb-1">Pengembangan Karakter</h5>
                                    <div class="star f-12 mb-3">
                                        <i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i
                                            class="fas fa-star text-warning"></i><i
                                            class="fas fa-star text-warning"></i><i
                                            class="fas fa-star-half-alt text-warning"></i>
                                    </div>
                                    <p class="mb-2 text-muted">Anak saya berkembang pesat di sini, tidak hanya akademis
                                        tapi juga karakternya. Lingkungannya sangat positif.</p>
                                    <h6 class="mb-0">Rina Wulandari, Orang Tua Siswa</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card wow fadeInRight" data-wow-delay="0.6s">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <img src="../assets/images/user/avatar-3.jpg"
                                        alt="Foto close-up alumni wanita berhijab tersenyum"
                                        class="img-fluid wid-40 rounded-circle">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="mb-1">Fasilitas Sangat Memadai</h5>
                                    <div class="star f-12 mb-3">
                                        <i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i
                                            class="fas fa-star text-warning"></i><i
                                            class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i>
                                    </div>
                                    <p class="mb-2 text-muted">Fasilitasnya lengkap dan modern, membuat kegiatan belajar
                                        mengajar menjadi sangat efektif dan menyenangkan.</p>
                                    <h6 class="mb-0">Siti Aminah, Alumni</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endsection