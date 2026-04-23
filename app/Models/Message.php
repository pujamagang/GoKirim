<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'order_id',
        'sender_id',
        'sender_type', 
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read'    => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // sender_id merujuk ke tabel users (baik customer maupun driver)
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}