<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Major extends Model
{
    use HasFactory;

    // Penting: tabel yang dipakai itu 'jurusans'
    protected $table = 'jurusans';

    // Biar tidak pusing dengan nama kolom, kita buat saja semua kolom boleh diisi
    protected $guarded = [];

    public function biodatas(): HasMany
    {
        return $this->hasMany(Biodata::class);
    }
}
