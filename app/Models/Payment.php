<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    const METHOD_CASH     = 'cash';
    const METHOD_TRANSFER = 'transfer';

    const STATUS_UNPAID   = 'unpaid';
    const STATUS_WAITING  = 'waiting_verification';
    const STATUS_PAID     = 'paid';
    const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'amount',
        'method',
        'status',
        'proof_file',
        'paid_at',
        'verified_by',
        'notes',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
