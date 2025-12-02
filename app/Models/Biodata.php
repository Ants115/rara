<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    use HasFactory;

    /**
     * $guarded = [] artinya: "Tidak ada kolom yang dijaga ketat".
     * Semua kolom boleh diisi secara massal (Mass Assignment) selama validasi di Controller lolos.
     * Ini jauh lebih praktis daripada menggunakan $fillable untuk puluhan kolom.
     */
    protected $guarded = []; 

    // Relasi ke User (Opsional, tapi bagus ada)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}