<?php

namespace App\Observers;

use App\Models\Message;
use App\Models\Order;

class OrderObserver
{
    /**
     * Dipanggil setiap kali record Order di-update.
     * Jika status berubah menjadi 'selesai' atau 'batal',
     * set expires_at = sekarang + 24 jam pada semua pesan order tersebut.
     */
    public function updated(Order $order): void
    {
        if (
            $order->isDirty('status') &&
            in_array($order->status, ['selesai', 'batal'])
        ) {
            Message::where('order_id', $order->id)
                   ->whereNull('expires_at')
                   ->update(['expires_at' => now()->addHours(24)]);
        }
    }
}