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
    | REALTIME ORDERS (JSON)
    |--------------------------------------------------------------------------
    */
    public function realtimeOrders()
    {
        $driver = Auth::user();

        $orders = Order::where('status', 'pending')
            ->whereNull('driver_id')
            ->where(function ($q) use ($driver) {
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
    | DETAIL PESANAN — redirect ke orders (modal)
    |--------------------------------------------------------------------------
    */
    public function detail($id)
    {
        return redirect()->route('driver.orders');
    }

    /*
    |--------------------------------------------------------------------------
    | TERIMA ORDER
    |--------------------------------------------------------------------------
    */
    public function accept($id)
    {
        $driver = Auth::user();

        $order = Order::where('status', 'pending')
            ->whereNull('driver_id')
            ->findOrFail($id);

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

        $order->update([
            'driver_id' => $driver->id,
            'status'    => 'diproses',
        ]);

        Message::create([
            'order_id'    => $order->id,
            'sender_id'   => $driver->id,
            'sender_type' => 'driver',
            'message'     => "Halo! Saya " . $driver->name . ", driver Anda untuk pengiriman ini. Saya akan segera menuju lokasi Anda. Terima kasih telah menggunakan GoKirim! 🚚",
            'is_read'     => false,
            'expires_at'  => null,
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
            'is_read'     => false,
            'expires_at'  => null,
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

        return redirect()->route('driver.orders')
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
    | ↓ DIUBAH: hanya order aktif yang muncul di panel chat
    |   order selesai/batal otomatis hilang dari list
    |--------------------------------------------------------------------------
    */
    public function chat()
    {
        $activeOrders = Order::where('driver_id', Auth::id())
            ->whereIn('status', ['diproses']) // ← hanya aktif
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
            ->notExpired()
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

        if (in_array($order->status, ['selesai', 'batal'])) {
            return response()->json([
                'message' => 'Tidak dapat mengirim pesan. Order sudah ' . $order->status . '.',
            ], 403);
        }

        $message = Message::create([
            'order_id'    => $order->id,
            'sender_id'   => Auth::id(),
            'sender_type' => 'driver',
            'message'     => $request->message,
            'is_read'     => false,
            'expires_at'  => null,
        ]);

        return response()->json([
            'success' => true,
            'data'    => [
                'id'          => $message->id,
                'sender_id'   => $message->sender_id,
                'sender_type' => $message->sender_type,
                'message'     => $message->message,
                'is_read'     => $message->is_read,
                'created_at'  => $message->created_at->toISOString(),
            ],
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | CHAT — status order + expires_at
    |--------------------------------------------------------------------------
    */
    public function getOrderStatus($orderId)
    {
        $order = Order::where('driver_id', Auth::id())->findOrFail($orderId);

        $expiresAt = Message::where('order_id', $orderId)
            ->whereNotNull('expires_at')
            ->value('expires_at');

        return response()->json([
            'status'     => $order->status,
            'expires_at' => $expiresAt,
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
    | UPDATE KAPASITAS PENUMPANG (terpisah dari profil)
    |--------------------------------------------------------------------------
    */
    public function updateKapasitas(Request $request)
    {
        $request->validate([
            'car_type'      => ['required', 'in:standar,xl'],
            'max_passenger' => ['required', 'integer', 'min:1', 'max:7'],
        ]);

        if (Auth::user()->vehicle_type !== 'mobil') {
            return back()->with('error', 'Fitur ini hanya untuk driver mobil.');
        }

        // Batasi max_passenger sesuai tipe mobil
        $carType      = $request->car_type;
        $maxPassenger = (int) $request->max_passenger;

        if ($carType === 'standar') {
            $maxPassenger = min($maxPassenger, 4); // standar maks 4
        } else {
            $maxPassenger = min(max($maxPassenger, 5), 7); // xl antara 5-7
        }

        Auth::user()->update([
            'car_type'      => $carType,
            'max_passenger' => $maxPassenger,
        ]);

        return back()->with('status', 'kapasitas-updated');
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
    |--------------------------------------------------------------------------
    */
    private function getDriverOrders()
    {
        $driver = Auth::user();

        return Order::where(function ($q) use ($driver) {
            $q->where(function ($pending) use ($driver) {
                $pending->where('status', 'pending')
                        ->whereNull('driver_id')
                        ->where(function ($vehicle) use ($driver) {
                            $vehicle->whereNull('vehicle_type')
                                    ->orWhere('vehicle_type', '')
                                    ->orWhere('vehicle_type', $driver->vehicle_type);
                        })
                        ->where(function ($carFilter) use ($driver) {
                            // Jika driver tidak pakai mobil, skip filter mobil
                            $carFilter->where(function ($q2) use ($driver) {
                                $q2->where('vehicle_type', '!=', 'mobil')
                                   ->orWhereNull('vehicle_type');
                            })->orWhere(function ($q2) use ($driver) {
                                // Order mobil: cocokkan car_type driver
                                $q2->where('vehicle_type', 'mobil')
                                   ->where(function ($q3) use ($driver) {
                                       // Jika order tidak set car_type → tampil ke semua driver mobil
                                       $q3->whereNull('car_type')
                                          ->orWhere('car_type', $driver->car_type ?? 'standar');
                                   })
                                   // Filter kapasitas penumpang
                                   ->where('passenger_count', '<=', $driver->max_passenger ?? 4);
                            });
                        });
            });
        })->orWhere(function ($q) use ($driver) {
            $q->where('driver_id', $driver->id);
        })
        ->with(['user', 'payment'])
        ->latest()
        ->get();
    }
}