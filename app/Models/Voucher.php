<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'description',
        'discount_type',
        'discount_value',
        'quota',
        'used_count',
        'min_order',
        'expired_at',
        'status',
    ];

    protected $casts = [
        'expired_at' => 'date',
    ];

    public function isValid(): bool
    {
        return $this->status === 'aktif'
            && $this->used_count < $this->quota
            && $this->expired_at->isFuture();
    }
}