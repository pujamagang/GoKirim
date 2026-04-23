<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rating;
use App\Models\Order;

class RatingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SIMPAN RATING
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'order_id'  => 'required|exists:orders,id',
            'driver_id' => 'required|exists:users,id',
            'rating'    => 'required|integer|min:1|max:5',
            'review'    => 'nullable|string|max:500',
        ]);

        // Pastikan order milik user yang login
        $order = Order::where('id', $request->order_id)
            ->where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->firstOrFail();

        // Cek apakah sudah pernah memberi rating untuk order ini
        $existing = Rating::where('order_id', $request->order_id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'Anda sudah memberi rating untuk order ini.');
        }

        // Simpan rating
        Rating::create([
            'order_id'  => $request->order_id,
            'driver_id' => $request->driver_id,
            'user_id'   => Auth::id(),
            'rating'    => $request->rating,
            'review'    => $request->review,
        ]);

        return redirect()->route('pesanan.detail', $request->order_id)
            ->with('success', 'Terima kasih! Rating Anda telah dikirim. ⭐');
    }
}