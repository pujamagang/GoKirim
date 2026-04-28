<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $guarded = [];

    protected $casts = [
        'amount'       => 'decimal:2',
        'processed_at' => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'     => '⏳ Menunggu',
            'approved'    => '✅ Disetujui',
            'rejected'    => '❌ Ditolak',
            'transferred' => '💸 Ditransfer',
            default       => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'     => 'amber',
            'approved'    => 'blue',
            'rejected'    => 'red',
            'transferred' => 'green',
            default       => 'gray',
        };
    }
}