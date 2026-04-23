<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'driver_id',
        'service_type',
        'resi',
        'pickup_location',
        'destination',
        'distance',
        'item_name',
        'receiver_name',
        'notes',
        'vehicle_type',
        'payment_method',
        'payment_confirmed',
        'price',
        'status',
    ];

    protected $casts = [
        'payment_confirmed' => 'boolean',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    // ✅ Relasi ke tabel payments
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // ── Accessor labels ──
    public function getPaymentLabelAttribute(): string
    {
        return match($this->payment_method) {
            'cash'     => '💵 Tunai',
            'transfer' => '🏦 Transfer Bank',
            'ewallet'  => '📱 E-Wallet',
            'qris'     => '⬛ QRIS',
            default    => '💵 Tunai',
        };
    }

    public function getVehicleLabelAttribute(): string
    {
        return match($this->vehicle_type) {
            'motor' => '🏍️ Motor',
            'mobil' => '🚗 Mobil',
            default => '-',
        };
    }

    public function getServiceLabelAttribute(): string
    {
        return match($this->service_type) {
            'kirim_barang' => '📦 Kirim Barang',
            'antar_orang'  => '👥 Antar Orang',
            default        => $this->service_type,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'  => '⏳ Menunggu Driver',
            'diproses' => '🔄 Sedang Diproses',
            'selesai'  => '✅ Selesai',
            'batal'    => '❌ Dibatalkan',
            default    => $this->status,
        };
    }

    // ✅ Cek apakah sudah bayar (gabungkan cek order & payment record)
    public function isPaid(): bool
    {
        if ($this->payment_method === 'cash') return true;
        if ($this->payment_confirmed) return true;
        if ($this->payment && $this->payment->status === 'lunas') return true;
        return false;
    }
}