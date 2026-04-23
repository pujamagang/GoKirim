<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'amount',
        'method',       // cash, transfer, ewallet, qris
        'status',       // pending, lunas, gagal
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'paid_at'    => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ── Label & icon metode bayar ──
    public function getMethodLabelAttribute(): string
    {
        return match($this->method) {
            'cash'     => '💵 Tunai',
            'transfer' => '🏦 Transfer Bank',
            'ewallet'  => '📱 E-Wallet',
            'qris'     => '⬛ QRIS',
            default    => ucfirst($this->method),
        };
    }

    // ── Apakah sudah lunas ──
    public function isPaid(): bool
    {
        if ($this->method === 'cash') return true;
        return $this->status === 'lunas';
    }
}