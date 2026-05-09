<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'vehicle_type', 
        'plate_number', 
        'max_passenger', 
        'photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'created_at'        => 'datetime',  
            'updated_at'        => 'datetime',  
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function driver()
    {
        return $this->hasOne(Driver::class);
    }
}