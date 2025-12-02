<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->unique(); // 1 user = 1 pendaftaran
            $table->string('registration_number')->unique(); // Nomor Registrasi Unik
            $table->foreignId('major_id')->nullable()->constrained()->onDelete('set null'); // Pilihan Jurusan
            $table->decimal('selection_score', 5, 2)->default(0.00)->comment('Nilai akhir seleksi');
            $table->enum('final_status', ['pending', 'verified', 'accepted', 'rejected'])->default('pending');
            $table->boolean('paid_fee')->default(false)->comment('Status pembayaran formulir');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};