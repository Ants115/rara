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
    // 1. Tabel Jurusan (Agar dinamis)
    Schema::create('jurusans', function (Blueprint $table) {
        $table->id();
        $table->string('kode')->unique(); // RPL, TKJ
        $table->string('nama_jurusan');   // Rekayasa Perangkat Lunak
        $table->integer('kuota')->default(0);
        $table->timestamps();
    });

    // 2. Tabel Settings (Untuk simpan Tanggal & Status)
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('key')->unique(); // status_ppdb, tgl_mulai, tgl_selesai
        $table->string('value')->nullable();
        $table->timestamps();
    });

    // Opsional: Langsung isi data awal (Seeder mini)
    DB::table('jurusans')->insert([
        ['kode' => 'RPL', 'nama_jurusan' => 'Rekayasa Perangkat Lunak', 'kuota' => 100],
        ['kode' => 'TKJ', 'nama_jurusan' => 'Teknik Komputer Jaringan', 'kuota' => 100],
        ['kode' => 'AKL', 'nama_jurusan' => 'Akuntansi Keuangan Lembaga', 'kuota' => 100],
        ['kode' => 'DKV', 'nama_jurusan' => 'Desain Komunikasi Visual', 'kuota' => 80],
    ]);

    DB::table('settings')->insert([
        ['key' => 'status_ppdb', 'value' => 'buka'], // buka / tutup
        ['key' => 'tgl_mulai', 'value' => date('Y-m-d')],
        ['key' => 'tgl_selesai', 'value' => date('Y-m-d', strtotime('+30 days'))],
    ]);
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings_and_jurusans');
    }
};
