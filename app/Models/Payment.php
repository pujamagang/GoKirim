<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // Matikan semua batasan mass assignment agar updateOrCreate selalu bekerja
    protected $guarded = [];

    protected $casts = [
        'paid_at'                   => 'datetime',
        'payment_proof_uploaded_at' => 'datetime',
        'amount'                    => 'decimal:2',
        'created_at'                => 'datetime',
        'updated_at'                => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return match($this->method) {
            'cash'     => '💵 Tunai',
            'transfer' => '🏦 Transfer Bank',
            'ewallet'  => '📱 E-Wallet',
            'qris'     => '⬛ QRIS',
            default    => ucfirst($this->method ?? ''),
        };
    }

    public function isPaid(): bool
    {
        if ($this->method === 'cash') return true;
        return $this->status === 'lunas';
    }
}