<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Message;
use App\Models\Voucher;

class CustomerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HOME
    |--------------------------------------------------------------------------
    */
    public function home()
    {
        $userId = Auth::id();
        $orders = Order::where('user_id', $userId)->latest()->get();

        $totalOrders   = $orders->count();
        $selesaiOrders = $orders->where('status', 'selesai')->count();
        $activeOrders  = $orders->whereIn('status', ['pending', 'diproses'])->count();
        $recentOrders  = $orders->take(5);

        $availableVouchers = collect();
        if (Schema::hasTable('vouchers')) {
            $availableVouchers = Voucher::where('status', 'aktif')
                ->where(function ($q) {
                    $q->whereNull('expired_at')
                      ->orWhere('expired_at', '>=', now()->toDateString());
                })
                ->whereRaw('used_count < quota')
                ->orderBy('expired_at')
                ->get();
        }

        return view('customer.home', compact(
            'totalOrders', 'selesaiOrders', 'activeOrders',
            'recentOrders', 'availableVouchers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | KIRIM BARANG
    |--------------------------------------------------------------------------
    */
    public function kirimBarang()
    {
        $vouchers = $this->getActiveVouchers();
        return view('customer.kirim_barang', compact('vouchers'));
    }

    public function kirimBarangStore(Request $request)
    {
        $request->validate([
            'pickup_location' => 'required|string|max:255',
            'destination'     => 'required|string|max:255',
            'item_name'       => 'required|string|max:255',
            'receiver_name'   => 'required|string|max:255',
            'notes'           => 'nullable|string|max:500',
            'vehicle_type'    => 'required|in:motor,mobil',
            'payment_method'  => 'required|in:cash,transfer,ewallet,qris',
        ]);

        [$basePrice, $discountAmount, $finalPrice, $voucherCode] =
            $this->calculatePrice($request);

        $resi  = 'KRM' . strtoupper(uniqid());
        $order = Order::create([
            'user_id'         => Auth::id(),
            'service_type'    => 'kirim_barang',
            'resi'            => $resi,
            'pickup_location' => $request->pickup_location,
            'destination'     => $request->destination,
            'distance'        => (int) $request->distance,
            'item_name'       => $request->item_name,
            'receiver_name'   => $request->receiver_name,
            'notes'           => $request->notes,
            'vehicle_type'    => $request->vehicle_type,
            'payment_method'  => $request->payment_method,
            'price'           => $finalPrice,
            'status'          => 'pending',
        ]);

        $this->createPaymentRecord($order);

        return redirect()->route('pesanan.detail', $order->id)
            ->with('success', 'Pesanan berhasil dibuat! Resi: ' . $resi . ' 🚀');
    }

    /*
    |--------------------------------------------------------------------------
    | ANTAR ORANG
    |--------------------------------------------------------------------------
    */
    public function antarOrang()
    {
        $vouchers = $this->getActiveVouchers();
        return view('customer.antar_orang', compact('vouchers'));
    }

    public function antarOrangStore(Request $request)
    {
        $request->validate([
            'pickup_location' => 'required|string|max:255',
            'destination'     => 'required|string|max:255',
            'vehicle_type'    => 'required|in:motor,mobil',
            'payment_method'  => 'required|in:cash,transfer,ewallet,qris',
        ]);

        [$basePrice, $discountAmount, $finalPrice, $voucherCode] =
            $this->calculatePrice($request);

        $resi  = 'ANT' . strtoupper(uniqid());
        $order = Order::create([
            'user_id'         => Auth::id(),
            'service_type'    => 'antar_orang',
            'resi'            => $resi,
            'pickup_location' => $request->pickup_location,
            'destination'     => $request->destination,
            'distance'        => (int) $request->distance,
            'vehicle_type'    => $request->vehicle_type,
            'payment_method'  => $request->payment_method,
            'price'           => $finalPrice,
            'status'          => 'pending',
        ]);

        $this->createPaymentRecord($order);

        return redirect()->route('pesanan.detail', $order->id)
            ->with('success', 'Pesanan berhasil dibuat! Resi: ' . $resi . ' 🚀');
    }

    /*
    |--------------------------------------------------------------------------
    | PESANAN AKTIF
    |--------------------------------------------------------------------------
    */
    public function pesanan()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('payment')
            ->whereIn('status', ['pending', 'diproses'])
            ->latest()
            ->get();

        return view('customer.pesanan', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT
    |--------------------------------------------------------------------------
    */
    public function pesananHistory()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['driver', 'payment'])
            ->whereIn('status', ['selesai', 'batal'])
            ->latest()
            ->get();

        return view('customer.riwayat', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PESANAN
    |--------------------------------------------------------------------------
    */
    public function detail($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with(['driver', 'payment'])  // ← payment sudah di-load
            ->findOrFail($id);

        $existingRating = null;
        if ($order->status === 'selesai') {
            $existingRating = \App\Models\Rating::where('order_id', $order->id)
                ->where('user_id', Auth::id())
                ->first();
        }

        $paymentInstructions = $this->getPaymentInstructions($order);

        return view('customer.detail_pesanan', compact(
            'order', 'existingRating', 'paymentInstructions'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | KONFIRMASI BAYAR — DIPERBAIKI
    | Hanya berlaku untuk cash. Non-cash WAJIB upload bukti dulu.
    |--------------------------------------------------------------------------
    */
    public function konfirmasiBayar(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('payment')
            ->findOrFail($id);

        // Cash: langsung lunas
        if ($order->payment_method === 'cash') {
            if ($order->payment) {
                $order->payment->update([
                    'status'  => 'lunas',
                    'paid_at' => now(),
                    'notes'   => 'Pembayaran tunai dikonfirmasi customer',
                ]);
            }
            $order->update(['payment_confirmed' => true]);
            return back()->with('success', '✅ Pembayaran tunai berhasil dikonfirmasi!');
        }

        // Non-cash: WAJIB ada bukti pembayaran dulu
        $payment = $order->payment;

        if (!$payment || !$payment->bukti_pembayaran) {
            return back()->with('error', '❌ Harap upload bukti pembayaran terlebih dahulu sebelum konfirmasi.');
        }

        if ($payment->status === 'lunas') {
            return back()->with('info', 'Pembayaran sudah lunas.');
        }

        if ($payment->status === 'menunggu_verifikasi') {
            return back()->with('info', '🔍 Bukti pembayaran sedang diverifikasi admin. Mohon tunggu.');
        }

        // Jika status pending/ditolak tapi ada bukti — set menunggu verifikasi
        $payment->update([
            'status'                    => 'menunggu_verifikasi',
            'payment_proof_uploaded_at' => $payment->payment_proof_uploaded_at ?? now(),
        ]);

        return back()->with('success', '✅ Konfirmasi dikirim! Admin akan memverifikasi bukti pembayaran kamu.');
    }

    /*
    |--------------------------------------------------------------------------
    | BATALKAN PESANAN
    |--------------------------------------------------------------------------
    */
    public function batalkan(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'required|string|min:5|max:500',
        ]);

        $order = Order::where('id', $id)
                      ->where('user_id', Auth::id())
                      ->whereNotIn('status', ['selesai', 'batal'])
                      ->firstOrFail();

        $order->update([
            'status'            => 'batal',
            'alasan_pembatalan' => $request->alasan,
        ]);

        return back()->with('success', '✅ Pesanan ' . $order->resi . ' berhasil dibatalkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | TRACKING
    |--------------------------------------------------------------------------
    */
    public function tracking(Request $request)
    {
        $order = null;

        if ($request->filled('resi')) {
            $order = Order::where('user_id', Auth::id())
                ->where(function ($q) use ($request) {
                    $q->where('resi', $request->resi)
                      ->orWhere('id', $request->resi);
                })
                ->with('driver')
                ->first();
        }

        return view('customer.tracking', compact('order'));
    }

    public function trackingShow($id)
    {
        return Order::where('user_id', Auth::id())
            ->with('driver')
            ->findOrFail($id);
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI
    |--------------------------------------------------------------------------
    */
    public function notifikasi()
    {
        $notifications = collect();

        if (Schema::hasTable('notifications')) {
            $notifications = DB::table('notifications')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

            DB::table('notifications')
                ->where('user_id', Auth::id())
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('customer.notifikasi', compact('notifications'));
    }

    /*
    |--------------------------------------------------------------------------
    | BANTUAN
    |--------------------------------------------------------------------------
    */
    public function bantuan()
    {
        return view('customer.bantuan');
    }

    /*
    |--------------------------------------------------------------------------
    | CHAT
    |--------------------------------------------------------------------------
    */
    public function chat()
    {
        $activeOrders = Order::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'diproses', 'selesai'])
            ->with(['driver', 'user'])
            ->latest()
            ->get();

        return view('customer.chat', compact('activeOrders'));
    }

    public function getMessages($orderId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        $messages = \App\Models\Message::where('order_id', $orderId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn($m) => [
                'id'          => $m->id,
                'sender_id'   => $m->sender_id,
                'sender_type' => $m->sender_type
                    ?? ($m->sender?->role === 'driver' ? 'driver' : 'user'),
                'message'     => $m->message,
                'is_read'     => $m->is_read ?? false,
                'created_at'  => $m->created_at->toISOString(),
            ]);

        \App\Models\Message::where('order_id', $orderId)
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'message'  => 'required|string|max:1000',
        ]);

        $order   = Order::where('user_id', Auth::id())->findOrFail($request->order_id);
        $message = \App\Models\Message::create([
            'order_id'    => $order->id,
            'sender_id'   => Auth::id(),
            'sender_type' => 'user',
            'message'     => $request->message,
        ]);

        return response()->json(['success' => true, 'data' => [
            'id'          => $message->id,
            'sender_id'   => $message->sender_id,
            'sender_type' => $message->sender_type,
            'message'     => $message->message,
            'created_at'  => $message->created_at->toISOString(),
        ]]);
    }

    

    /*
    |--------------------------------------------------------------------------
    | PRIVATE HELPERS
    |--------------------------------------------------------------------------
    */
    private function getActiveVouchers()
    {
        if (!Schema::hasTable('vouchers')) return collect();

        return Voucher::where('status', 'aktif')
            ->where(function ($q) {
                $q->whereNull('expired_at')
                  ->orWhere('expired_at', '>=', now()->toDateString());
            })
            ->whereRaw('used_count < quota')
            ->orderBy('expired_at')
            ->get();
    }

    private function calculatePrice(Request $request): array
    {
        $distance   = max(1, (int) $request->distance);
        $pricePerKm = $request->vehicle_type === 'mobil' ? 5000 : 2000;
        $basePrice  = $distance * $pricePerKm;

        $discountAmount = 0;
        $voucherCode    = null;

        if ($request->filled('voucher_code') && Schema::hasTable('vouchers')) {
            $voucher = Voucher::where('code', strtoupper($request->voucher_code))
                ->where('status', 'aktif')
                ->where(function ($q) {
                    $q->whereNull('expired_at')
                      ->orWhere('expired_at', '>=', now()->toDateString());
                })
                ->whereRaw('used_count < quota')
                ->first();

            if ($voucher && $basePrice >= (float) $voucher->min_order) {
                $discountAmount = $voucher->discount_type === 'persen'
                    ? (int) round($basePrice * $voucher->discount_value / 100)
                    : (int) min($voucher->discount_value, $basePrice);

                $voucherCode = $voucher->code;
                $voucher->increment('used_count');
            }
        }

        $finalPrice = $basePrice - $discountAmount;

        return [$basePrice, $discountAmount, $finalPrice, $voucherCode];
    }

    private function createPaymentRecord(Order $order): void
    {
        if (!Schema::hasTable('payments')) return;

        $isCash = $order->payment_method === 'cash';

        Payment::create([
            'order_id'                  => $order->id,
            'user_id'                   => $order->user_id,
            'amount'                    => $order->price,
            'method'                    => $order->payment_method,
            'status'                    => $isCash ? 'lunas' : 'pending',
            'paid_at'                   => $isCash ? now() : null,
            'bukti_pembayaran'          => null,   // ← eksplisit null
            'payment_proof_uploaded_at' => null,   // ← eksplisit null
            'notes'                     => $isCash
                ? 'Pembayaran tunai — konfirmasi saat driver tiba'
                : null,
        ]);
    }

    private function getPaymentInstructions(Order $order): array
    {
        $amount = 'Rp ' . number_format($order->price, 0, ',', '.');

        return match($order->payment_method) {
            'cash' => [
                'title'  => '💵 Pembayaran Tunai',
                'color'  => 'green',
                'steps'  => [
                    'Siapkan uang tunai sebesar ' . $amount,
                    'Bayarkan langsung kepada driver saat tiba',
                    'Driver akan konfirmasi penerimaan',
                    'Status pembayaran otomatis lunas',
                ],
                'note'   => 'Pastikan uang sudah disiapkan sebelum driver datang.',
                'isPaid' => true,
            ],
            'transfer' => [
                'title'  => '🏦 Transfer Bank',
                'color'  => 'blue',
                'steps'  => [
                    'Transfer sebesar ' . $amount . ' ke rekening berikut:',
                    'BRI: 1234-5678-9012 a.n GoKirim',
                    'BCA: 0987-6543-2109 a.n GoKirim',
                    'Mandiri: 1122-3344-5566 a.n GoKirim',
                    'Sertakan nomor resi ' . $order->resi . ' di keterangan',
                    'Upload bukti transfer di bawah ini',
                ],
                'note'   => 'Upload bukti transfer agar admin dapat memverifikasi pembayaran.',
                'isPaid' => $order->isPaid(),
            ],
            'ewallet' => [
                'title'  => '📱 E-Wallet',
                'color'  => 'purple',
                'steps'  => [
                    'Bayar sebesar ' . $amount . ' via E-Wallet',
                    'GoPay / OVO / DANA: 0812-3456-7890 a.n GoKirim',
                    'Sertakan nomor resi ' . $order->resi . ' di catatan',
                    'Screenshot bukti pembayaran',
                    'Upload bukti di bawah ini',
                ],
                'note'   => 'Upload screenshot bukti pembayaran untuk verifikasi admin.',
                'isPaid' => $order->isPaid(),
            ],
            'qris' => [
                'title'  => '⬛ QRIS',
                'color'  => 'orange',
                'steps'  => [
                    'Scan kode QRIS GoKirim di bawah ini',
                    'Masukkan nominal ' . $amount,
                    'Konfirmasi pembayaran di aplikasi e-wallet kamu',
                    'Screenshot bukti pembayaran',
                    'Upload bukti di bawah ini',
                ],
                'note'   => 'Upload screenshot QRIS sebagai bukti pembayaran.',
                'isPaid' => $order->isPaid(),
            ],
            default => [
                'title'  => '💳 Pembayaran',
                'color'  => 'green',
                'steps'  => ['Ikuti instruksi dari driver'],
                'note'   => '',
                'isPaid' => $order->isPaid(),
            ],
        };
    }
}