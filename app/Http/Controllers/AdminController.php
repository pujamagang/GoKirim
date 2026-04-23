<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */
    private function shareNotifCount(): void
    {
        $unreadNotifCount = 0;
        if (Schema::hasTable('notifications')) {
            try {
                $unreadNotifCount = DB::table('notifications')
                    ->where('is_read', false)
                    ->count();
            } catch (\Exception $e) {}
        }
        View::share('unreadNotifCount', $unreadNotifCount);
    }


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $orders       = Order::with('user')->latest()->get();
        $totalRevenue = Order::sum('price');
        $drivers      = User::where('role', 'driver')->get();
        $customers    = User::where('role', 'customer')->get();
 
        $revenueData = Order::select(
            DB::raw('DAYNAME(created_at) as day'),
            DB::raw('SUM(price) as total')
        )->groupBy('day')->pluck('total', 'day');
 
        $orderData = Order::select(
            DB::raw('DAYNAME(created_at) as day'),
            DB::raw('COUNT(*) as total')
        )->groupBy('day')->pluck('total', 'day');
 
        $driverRevenue = collect();
        if (Schema::hasColumn('orders', 'driver_id')) {
            $driverRevenue = Order::select(
                'driver_id',
                DB::raw('SUM(price) as total_revenue'),
                DB::raw('COUNT(*) as total_order')
            )
            ->with('driver')
            ->whereNotNull('driver_id')
            ->groupBy('driver_id')
            ->orderByDesc('total_revenue')
            ->get();
        }
 
        $this->shareNotifCount();
        return view('admin.dashboard', compact(
            'orders', 'totalRevenue', 'drivers', 'customers',
            'revenueData', 'orderData', 'driverRevenue'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | ORDER — CRUD
    |--------------------------------------------------------------------------
    */
    public function orders()
    {
        $orders = Order::with('user')->latest()->get();
        $this->shareNotifCount();
        return view('admin.orders', compact('orders'));
    }

    public function orderShow($id)
    {
        $order = Order::with('user')->findOrFail($id);
        $this->shareNotifCount();
        return view('admin.orders-show', compact('order'));
    }

    public function orderEdit($id)
    {
        $order = Order::with('user')->findOrFail($id);
        $this->shareNotifCount();
        return view('admin.orders-edit', compact('order'));
    }

    public function orderUpdate(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'service_type' => 'required|string|max:100',
            'destination'  => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'status'       => 'required|in:pending,diproses,selesai',
        ]);

        $order->update([
            'service_type' => $request->service_type,
            'destination'  => $request->destination,
            'price'        => $request->price,
            'status'       => $request->status,
        ]);

        return redirect()->route('admin.orders')->with('success', 'Order berhasil diperbarui');
    }

    public function orderDestroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route('admin.orders')->with('success', 'Order berhasil dihapus');
    }


    /*
    |--------------------------------------------------------------------------
    | DRIVER — CRUD
    | Data driver ada di tabel users (role = 'driver')
    |--------------------------------------------------------------------------
    */
    public function drivers()
    {
        $drivers = User::where('role', 'driver')->latest()->get();
        $this->shareNotifCount();
        return view('admin.drivers', compact('drivers'));
    }

    public function storeDriver(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'nullable|string|min:6|confirmed',
            'vehicle_type' => 'nullable|string|max:50',
            'plate_number' => 'nullable|string|max:20',
            'status'       => 'required|in:0,1',
        ]);

        User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => Hash::make($request->password ?? '12345678'),
            'role'         => 'driver',
            'vehicle_type' => $request->vehicle_type,
            'plate_number' => strtoupper($request->plate_number ?? ''),
            'status'       => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Driver berhasil ditambahkan']);
    }

    public function updateDriver(Request $request, $id)
    {
        $driver = User::where('role', 'driver')->where('id', $id)->first();

        if (!$driver) {
            return response()->json(['success' => false, 'message' => 'Driver tidak ditemukan'], 404);
        }

        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $driver->id,
            'password'     => 'nullable|string|min:6|confirmed',
            'vehicle_type' => 'nullable|string|max:50',
            'plate_number' => 'nullable|string|max:20',
            'status'       => 'required|in:0,1',
        ]);

        $data = [
            'name'         => $request->name,
            'email'        => $request->email,
            'vehicle_type' => $request->vehicle_type,
            'plate_number' => strtoupper($request->plate_number ?? ''),
            'status'       => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $driver->update($data);
        return response()->json(['success' => true, 'message' => 'Driver berhasil diperbarui']);
    }

    public function destroyDriver($id)
    {
        $driver = User::where('role', 'driver')->where('id', $id)->first();

        if (!$driver) {
            return response()->json(['success' => false, 'message' => 'Driver tidak ditemukan'], 404);
        }

        $driver->delete();
        return response()->json(['success' => true, 'message' => 'Driver berhasil dihapus']);
    }


    /*
    |--------------------------------------------------------------------------
    | CUSTOMER
    |--------------------------------------------------------------------------
    */
    public function customers()
    {
        $customers = User::where('role', 'customer')->latest()->get();
        $this->shareNotifCount();
        return view('admin.customers', compact('customers'));
    }


    /*
    |--------------------------------------------------------------------------
    | HISTORI PEMESANAN
    |--------------------------------------------------------------------------
    */
    public function history()
    {
        $relations = ['user'];
        if (Schema::hasColumn('orders', 'driver_id')) {
            $relations[] = 'driver';
        }

        $orders = Order::with($relations)->latest()->get();
        $this->shareNotifCount();
        return view('admin.history', compact('orders'));
    }


    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN
    |--------------------------------------------------------------------------
    */
    public function payments()
    {
        $payments = Schema::hasTable('payments')
            ? \App\Models\Payment::with('order.user')->latest()->get()
            : collect();

        $this->shareNotifCount();
        return view('admin.payments', compact('payments'));
    }

    public function verifyPayment($id)
    {
        \App\Models\Payment::findOrFail($id)->update(['status' => 'lunas']);
        return response()->json(['success' => true, 'message' => 'Pembayaran diverifikasi']);
    }

    public function refund($id)
    {
        $payment = \App\Models\Payment::findOrFail($id);

        if ($payment->status !== 'lunas') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pembayaran dengan status lunas yang bisa direfund'
            ], 422);
        }

        $payment->update(['status' => 'refund']);

        return response()->json([
            'success' => true,
            'message' => 'Refund berhasil diproses'
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | ULASAN & RATING
    |--------------------------------------------------------------------------
    */
    public function reviews()
    {
        $reviews = Schema::hasTable('ratings')
            ? \App\Models\Rating::with(['user', 'driver'])->latest()->get()
            : collect();

        $this->shareNotifCount();
        return view('admin.reviews', compact('reviews'));
    }

    public function destroyReview($id)
    {
        \App\Models\Rating::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Ulasan berhasil dihapus']);
    }


    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI
    |--------------------------------------------------------------------------
    */
    public function notifications()
    {
        $notifications = collect();
        $broadcasts    = collect();

        if (Schema::hasTable('notifications')) {
            $notifications = DB::table('notifications')
                ->latest()
                ->get()
                ->map(function ($item) {
                    $item->created_at = \Carbon\Carbon::parse($item->created_at);
                    $item->updated_at = \Carbon\Carbon::parse($item->updated_at);
                    return $item;
                });

            $broadcasts = DB::table('notifications')
                ->where('is_broadcast', true)
                ->latest()
                ->get()
                ->map(function ($item) {
                    $item->created_at = \Carbon\Carbon::parse($item->created_at);
                    return $item;
                });
        }

        $this->shareNotifCount();
        return view('admin.notifications', compact('notifications', 'broadcasts'));
    }

    public function readNotification($id)
    {
        DB::table('notifications')->where('id', $id)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function readAllNotifications()
    {
        DB::table('notifications')->where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function broadcastNotification(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
            'target'  => 'required|in:all,customer,driver',
            'type'    => 'required|in:info,promo,alert,system',
        ]);

        $query = User::query();
        if ($request->target !== 'all') {
            $query->where('role', $request->target);
        }
        $recipients = $query->get();

        $now  = now();
        $rows = $recipients->map(fn($u) => [
            'user_id'      => $u->id,
            'title'        => $request->title,
            'message'      => $request->message,
            'type'         => $request->type,
            'is_read'      => false,
            'is_broadcast' => true,
            'created_at'   => $now,
            'updated_at'   => $now,
        ])->toArray();

        DB::table('notifications')->insert($rows);

        return response()->json([
            'success' => true,
            'message' => 'Broadcast terkirim ke ' . count($rows) . ' pengguna',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | VOUCHER — CRUD
    |--------------------------------------------------------------------------
    */
    public function vouchers()
    {
        $vouchers = Schema::hasTable('vouchers')
            ? \App\Models\Voucher::latest()->get()
            : collect();

        $this->shareNotifCount();
        return view('admin.vouchers', compact('vouchers'));
    }

    public function storeVoucher(Request $request)
    {
        $request->validate([
            'code'           => 'required|string|unique:vouchers,code|max:50',
            'discount_type'  => 'required|in:persen,nominal',
            'discount_value' => 'required|numeric|min:0',
            'quota'          => 'required|integer|min:1',
            'expired_at'     => 'required|date',
            'status'         => 'required|in:aktif,expired,habis',
        ]);

        \App\Models\Voucher::create([
            'code'           => strtoupper($request->code),
            'description'    => $request->description,
            'discount_type'  => $request->discount_type,
            'discount_value' => $request->discount_value,
            'quota'          => $request->quota,
            'used_count'     => 0,
            'min_order'      => $request->min_order ?? 0,
            'expired_at'     => $request->expired_at,
            'status'         => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Voucher berhasil dibuat']);
    }

    public function updateVoucher(Request $request, $id)
    {
        $voucher = \App\Models\Voucher::findOrFail($id);

        $request->validate([
            'code'           => 'required|string|max:50|unique:vouchers,code,' . $voucher->id,
            'discount_type'  => 'required|in:persen,nominal',
            'discount_value' => 'required|numeric|min:0',
            'quota'          => 'required|integer|min:1',
            'expired_at'     => 'required|date',
            'status'         => 'required|in:aktif,expired,habis',
        ]);

        $voucher->update([
            'code'           => strtoupper($request->code),
            'description'    => $request->description,
            'discount_type'  => $request->discount_type,
            'discount_value' => $request->discount_value,
            'quota'          => $request->quota,
            'min_order'      => $request->min_order ?? 0,
            'expired_at'     => $request->expired_at,
            'status'         => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Voucher berhasil diperbarui']);
    }

    public function destroyVoucher($id)
    {
        \App\Models\Voucher::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Voucher berhasil dihapus']);
    }


    /*
    |--------------------------------------------------------------------------
    | SETTINGS
    |--------------------------------------------------------------------------
    */
    public function settings()
    {
        $this->shareNotifCount();
        return view('admin.settings');
    }
}