<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Biodata extends Model
{
    use HasFactory;

    // Biar gampang, semua kolom bisa diisi lewat mass assignment
    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi utama ke tabel jurusans
    public function jurusan(): BelongsTo
    {
        // foreign key di tabel biodatas = pilihan_jurusan
        return $this->belongsTo(Jurusan::class, 'pilihan_jurusan');
    }

    // Alias, supaya kode lama `$biodata->major` tetap jalan
    public function major(): BelongsTo
    {
        return $this->jurusan();
    }
}
