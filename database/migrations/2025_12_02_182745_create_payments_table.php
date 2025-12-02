<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->unsignedBigInteger('amount');   // nominal rupiah

            $table->enum('method', ['cash', 'transfer'])
                ->nullable(); // belum pilih metode = null

            $table->enum('status', [
                'unpaid',
                'waiting_verification',
                'paid',
                'rejected',
            ])->default('unpaid');

            $table->string('proof_file')->nullable(); // path bukti transfer
            $table->timestamp('paid_at')->nullable();

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('notes')->nullable(); // catatan / alasan penolakan

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
