<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('biodatas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // 1. Identitas & Fisik
            $table->string('nisn')->unique();
            $table->string('nik')->unique();
            $table->string('no_kk'); 
            $table->string('nama_lengkap');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('jenis_tinggal'); 
            $table->integer('anak_ke'); 
            $table->integer('jumlah_saudara'); 
            $table->integer('tinggi_badan')->nullable(); 
            $table->integer('berat_badan')->nullable(); 
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu']);
            $table->string('no_hp_siswa');
            $table->string('email_siswa')->nullable();

            // 2. Alamat
            $table->text('alamat_jalan');
            $table->string('rt_rw');
            $table->string('desa_kelurahan');
            $table->string('kecamatan');
            $table->string('kabupaten_kota');

            // 3. Pendidikan
            $table->string('asal_sekolah');
            $table->year('tahun_lulus');
            $table->string('no_ijazah')->nullable();
            $table->double('nilai_rata_rata')->nullable(); // <-- INI YANG TADI HILANG
            $table->string('pilihan_jurusan');

            // 4. Data Ayah
            $table->string('nama_ayah')->nullable();
            $table->enum('status_ayah', ['Hidup', 'Meninggal', 'Cerai'])->default('Hidup'); 
            $table->string('pendidikan_ayah')->nullable(); 
            $table->string('pekerjaan_ayah')->nullable();
            
            // 5. Data Ibu
            $table->string('nama_ibu')->nullable();
            $table->enum('status_ibu', ['Hidup', 'Meninggal', 'Cerai'])->default('Hidup'); 
            $table->string('pendidikan_ibu')->nullable(); 
            $table->string('pekerjaan_ibu')->nullable();
            
            $table->string('penghasilan_ortu')->nullable();
            $table->string('no_hp_ortu')->nullable();

            // 6. Data Wali (Opsional)
            $table->string('nama_wali')->nullable();
            $table->string('hubungan_wali')->nullable();
            $table->string('pekerjaan_wali')->nullable();
            $table->string('no_hp_wali')->nullable();

            // 7. Upload Berkas (LENGKAP)
            $table->string('foto_siswa')->nullable();
            $table->string('file_kk')->nullable();
            $table->string('file_ijazah')->nullable(); 
            $table->string('file_akta')->nullable();
            $table->string('file_sktm')->nullable(); 
            $table->string('file_prestasi')->nullable(); 
            $table->string('file_pernyataan')->nullable(); 

            $table->enum('status_pendaftaran', ['pending', 'verified', 'rejected', 'accepted'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biodatas');
    }
};