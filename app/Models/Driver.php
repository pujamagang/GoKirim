<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'vehicle_type',
        'plate_number',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'status'     => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'password'   => 'hashed',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}