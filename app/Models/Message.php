<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'order_id',
        'sender_id',
        'message',
        'is_read',
        'expires_at',
    ];

    protected $casts = [
        'is_read'    => 'boolean',
        'expires_at' => 'datetime',
    ];

    // ── Relasi ──────────────────────────────────────────────
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // ── Scope: hanya pesan yang belum expired ────────────────
    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }
}