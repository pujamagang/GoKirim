<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use App\Models\Order;
use App\Models\Message;
use App\Models\Rating;

class DriverController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $orders = $this->getDriverOrders();
        return view('driver.dashboard', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | ORDER MASUK
    |--------------------------------------------------------------------------
    */
    public function orderMasuk()
    {
        $orders = $this->getDriverOrders();
        return view('driver.orders', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT ORDER
    |--------------------------------------------------------------------------
    */
    public function riwayatOrder()
    {
        $orders = Order::where('driver_id', Auth::id())
            ->with('user')->latest()->get();

        return view('driver.history', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | REALTIME ORDERS (JSON) — hanya order yang cocok dengan kendaraan driver
    |--------------------------------------------------------------------------
    */
    public function realtimeOrders()
    {
        $driver = Auth::user();

        $orders = Order::where('status', 'pending')
            ->whereNull('driver_id')
            ->where(function ($q) use ($driver) {
                // Tampilkan jika order tidak mensyaratkan kendaraan tertentu
                // ATAU kendaraan yang dibutuhkan cocok dengan kendaraan driver
                $q->whereNull('vehicle_type')
                  ->orWhere('vehicle_type', '')
                  ->orWhere('vehicle_type', $driver->vehicle_type);
            })
            ->with('user')
            ->latest()
            ->get();

        return response()->json($orders);
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PESANAN
    |--------------------------------------------------------------------------
    */
    public function detail($id)
    {
        $order = Order::where(function ($q) {
                        $q->where('driver_id', Auth::id())
                          ->orWhere(function ($q2) {
                              $q2->whereNull('driver_id')->where('status', 'pending');
                          });
                    })
                    ->with('user')
                    ->findOrFail($id);

        return view('driver.detail_pesanan', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | TERIMA ORDER
    | Validasi kendaraan sebelum menerima
    |--------------------------------------------------------------------------
    */
    public function accept($id)
    {
        $driver = Auth::user();

        $order = Order::where('status', 'pending')
            ->whereNull('driver_id')
            ->findOrFail($id);

        // --- Validasi kendaraan ---
        // Jika order mensyaratkan jenis kendaraan tertentu,
        // pastikan kendaraan driver cocok
        if (
            !empty($order->vehicle_type) &&
            strtolower(trim($order->vehicle_type)) !== strtolower(trim($driver->vehicle_type ?? ''))
        ) {
            return redirect()->route('driver.orders')
                ->with('error',
                    'Kendaraan kamu (' . ucfirst($driver->vehicle_type) . ') tidak sesuai. ' .
                    'Order ini membutuhkan ' . ucfirst($order->vehicle_type) . '.'
                );
        }

        // --- Proses terima order ---
        $order->update([
            'driver_id' => $driver->id,
            'status'    => 'diproses',
        ]);

        Message::create([
            'order_id'    => $order->id,
            'sender_id'   => $driver->id,
            'sender_type' => 'driver',
            'message'     => "Halo! Saya " . $driver->name . ", driver Anda untuk pengiriman ini. Saya akan segera menuju lokasi Anda. Terima kasih telah menggunakan GoKirim! 🚚",
        ]);

        return redirect()->route('driver.orders')
            ->with('success', 'Order diterima! Segera jemput customer. 🚀');
    }

    /*
    |--------------------------------------------------------------------------
    | TOLAK ORDER
    |--------------------------------------------------------------------------
    */
    public function reject($id)
    {
        Order::where('status', 'pending')
            ->whereNull('driver_id')
            ->findOrFail($id)
            ->update(['status' => 'batal']);

        return redirect()->route('driver.orders')
            ->with('success', 'Order ditolak.');
    }

    /*
    |--------------------------------------------------------------------------
    | SELESAIKAN ORDER
    |--------------------------------------------------------------------------
    */
    public function complete($id)
    {
        $order = Order::where('driver_id', Auth::id())
            ->where('status', 'diproses')
            ->findOrFail($id);

        $order->update(['status' => 'selesai']);

        Message::create([
            'order_id'    => $order->id,
            'sender_id'   => Auth::id(),
            'sender_type' => 'driver',
            'message'     => "Pengiriman telah selesai! Terima kasih telah menggunakan GoKirim. Jangan lupa berikan ulasan ya 😊",
        ]);

        return redirect()->route('driver.orders')
            ->with('success', 'Order selesai! Pendapatan ditambahkan. 🎉');
    }

    /*
    |--------------------------------------------------------------------------
    | KONFIRMASI PEMBAYARAN NON-TUNAI
    |--------------------------------------------------------------------------
    */
    public function konfirmasiBayar($id)
    {
        $order = Order::where('driver_id', Auth::id())
                       ->whereIn('status', ['pending', 'diproses'])
                       ->whereIn('payment_method', ['transfer', 'ewallet', 'qris'])
                       ->findOrFail($id);

        $order->update(['payment_confirmed' => true]);

        return redirect()->route('driver.detail', $id)
                         ->with('success', '✅ Pembayaran dikonfirmasi! Lanjutkan perjalanan.');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE LOKASI GPS
    |--------------------------------------------------------------------------
    */
    public function updateLocation(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        if (Schema::hasColumn('users', 'last_lat')) {
            Auth::user()->update([
                'last_lat' => $request->lat,
                'last_lng' => $request->lng,
            ]);
        }

        return response()->json(['success' => true]);
    }

    /*
    |--------------------------------------------------------------------------
    | PENGHASILAN & KOMISI
    |--------------------------------------------------------------------------
    */
    public function penghasilan()
    {
        $orders = Order::where('driver_id', Auth::id())
            ->with('user')->latest()->get();

        return view('driver.penghasilan', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | RATING & ULASAN
    |--------------------------------------------------------------------------
    */
    public function rating()
    {
        $ratings = Schema::hasTable('ratings')
            ? Rating::where('driver_id', Auth::id())->with('user')->latest()->get()
            : collect();

        return view('driver.rating', compact('ratings'));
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

        return view('driver.notifikasi', compact('notifications'));
    }

    /*
    |--------------------------------------------------------------------------
    | NAVIGASI
    |--------------------------------------------------------------------------
    */
    public function navigasi()
    {
        $activeOrder = Order::where('driver_id', Auth::id())
            ->where('status', 'diproses')
            ->with('user')
            ->first();

        return view('driver.navigasi', compact('activeOrder'));
    }

    /*
    |--------------------------------------------------------------------------
    | CHAT — halaman utama
    |--------------------------------------------------------------------------
    */
    public function chat()
    {
        $activeOrders = Order::where('driver_id', Auth::id())
            ->whereIn('status', ['diproses', 'selesai'])
            ->with('user')
            ->latest()
            ->get();

        return view('driver.chat', compact('activeOrders'));
    }

    /*
    |--------------------------------------------------------------------------
    | CHAT — ambil pesan (JSON)
    |--------------------------------------------------------------------------
    */
    public function getMessages($orderId)
    {
        $order = Order::where('driver_id', Auth::id())->findOrFail($orderId);

        $messages = Message::where('order_id', $orderId)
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

        Message::where('order_id', $orderId)
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    /*
    |--------------------------------------------------------------------------
    | CHAT — kirim pesan (JSON)
    |--------------------------------------------------------------------------
    */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'message'  => 'required|string|max:1000',
        ]);

        $order = Order::where('driver_id', Auth::id())
            ->findOrFail($request->order_id);

        $message = Message::create([
            'order_id'    => $order->id,
            'sender_id'   => Auth::id(),
            'sender_type' => 'driver',
            'message'     => $request->message,
        ]);

        return response()->json([
            'success' => true,
            'data'    => [
                'id'          => $message->id,
                'sender_id'   => $message->sender_id,
                'sender_type' => $message->sender_type,
                'message'     => $message->message,
                'created_at'  => $message->created_at->toISOString(),
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CHAT — jumlah pesan belum dibaca (JSON)
    |--------------------------------------------------------------------------
    */
    public function unreadMessageCount()
    {
        $count = Message::whereHas('order', function ($q) {
                        $q->where('driver_id', Auth::id());
                    })
                    ->where('sender_id', '!=', Auth::id())
                    ->where('is_read', false)
                    ->count();

        return response()->json(['count' => $count]);
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIK PERFORMA
    |--------------------------------------------------------------------------
    */
    public function statistik()
    {
        $orders = Order::where('driver_id', Auth::id())
            ->with('user')->latest()->get();

        $ratings = Schema::hasTable('ratings')
            ? Rating::where('driver_id', Auth::id())->get()
            : collect();

        return view('driver.statistik', compact('orders', 'ratings'));
    }

    /*
    |--------------------------------------------------------------------------
    | PENGATURAN
    |--------------------------------------------------------------------------
    */
    public function pengaturan()
    {
        $user = Auth::user();

        $completedToday = Order::where('driver_id', $user->id)
            ->whereDate('updated_at', today())
            ->where('status', 'selesai')
            ->count();

        $totalCompleted = Order::where('driver_id', $user->id)
            ->where('status', 'selesai')
            ->count();

        return view('driver.pengaturan', compact('completedToday', 'totalCompleted'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROFIL
    |--------------------------------------------------------------------------
    */
    public function updateProfil(Request $request)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . Auth::id()],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        Auth::user()->update($request->only('name', 'email', 'phone'));

        return back()->with('status', 'profile-updated');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PASSWORD
    |--------------------------------------------------------------------------
    */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini tidak sesuai.',
            ], 'updatePassword');
        }

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'password-updated');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE FOTO PROFIL (AJAX)
    |--------------------------------------------------------------------------
    */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $user = Auth::user();

        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        $path = $request->file('photo')->store('photos', 'public');
        $user->update(['photo' => $path]);

        return response()->json([
            'status' => 'ok',
            'path'   => asset('storage/' . $path),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PROFIL PUBLIK DRIVER
    |--------------------------------------------------------------------------
    */
    public function profilPublik($id)
    {
        $driver = \App\Models\User::where('id', $id)
            ->where('role', 'driver')
            ->firstOrFail();

        $totalCompleted = Order::where('driver_id', $id)
            ->where('status', 'selesai')
            ->count();

        $completedToday = Order::where('driver_id', $id)
            ->where('status', 'selesai')
            ->whereDate('updated_at', today())
            ->count();

        $ratings = collect();
        if (Schema::hasTable('ratings')) {
            $ratings = Rating::where('driver_id', $id)
                ->with('user')->latest()->take(10)->get();
        }

        $avgRating    = $ratings->avg('rating') ?? 0;
        $totalRatings = $ratings->count();

        $recentOrders = Order::where('driver_id', $id)
            ->where('status', 'selesai')
            ->with('user')->latest()->take(5)->get();

        return view('driver.profil_publik', compact(
            'driver', 'totalCompleted', 'completedToday',
            'ratings', 'avgRating', 'totalRatings', 'recentOrders'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER — ambil order yang relevan untuk driver ini
    |
    | Aturan tampil:
    |   1. Order pending tanpa driver → hanya jika vehicle_type cocok (atau kosong)
    |   2. Order yang sudah milik driver ini (semua status)
    |--------------------------------------------------------------------------
    */
    private function getDriverOrders()
    {
        $driver = Auth::user();

        return Order::where(function ($q) use ($driver) {

            // Pending & belum diambil driver manapun,
            // dengan filter kendaraan yang sesuai
            $q->where(function ($pending) use ($driver) {
                $pending->where('status', 'pending')
                        ->whereNull('driver_id')
                        ->where(function ($vehicle) use ($driver) {
                            $vehicle->whereNull('vehicle_type')
                                    ->orWhere('vehicle_type', '')
                                    ->orWhere('vehicle_type', $driver->vehicle_type);
                        });
            });

        })->orWhere(function ($q) use ($driver) {

            // Order yang sudah milik driver ini
            $q->where('driver_id', $driver->id);

        })
        ->with('user')
        ->latest()
        ->get();
    }
}